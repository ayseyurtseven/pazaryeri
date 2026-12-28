<?php

namespace App\Actions\Orders;

use App\Enums\ApprovalStatus;
use App\Enums\SubOrderStatus;
use App\Exceptions\MarketplaceException;
use App\Models\OrderItem;
use App\Models\ReturnRequest;
use App\Models\SubOrder;
use App\Notifications\ReturnResolvedNotification;
use App\Support\Money;
use Illuminate\Support\Facades\DB;

class ResolveReturnAction
{
    public function __construct(private readonly RefundAction $refund) {}

    public function execute(ReturnRequest $return, bool $approve, ?string $note = null): ReturnRequest
    {
        $resolved = DB::transaction(function () use ($return, $approve, $note) {
            $locked = ReturnRequest::query()->lockForUpdate()->findOrFail($return->id);

            if ($locked->status !== ApprovalStatus::Pending) {
                throw new MarketplaceException('Bu iade talebi daha önce sonuçlandırılmış.');
            }

            $locked->update([
                'status' => $approve ? ApprovalStatus::Approved : ApprovalStatus::Rejected,
                'seller_note' => $note,
                'resolved_at' => now(),
            ]);

            if ($approve) {
                $this->applyRefund($locked);
            }

            return $locked;
        });

        $resolved->orderItem->subOrder->order->user->notify(new ReturnResolvedNotification($resolved));

        return $resolved;
    }

    private function applyRefund(ReturnRequest $return): void
    {
        $item = $return->orderItem;
        $subOrder = SubOrder::query()->lockForUpdate()->findOrFail($item->sub_order_id);

        $item->variant?->increment('stock', $item->quantity);
        $this->refund->execute($subOrder->order, Money::toKurus($return->refund_amount));

        // İade edilen ürünlerin komisyonu satıcıdan kesilmez.
        $remaining = $subOrder->items()
            ->whereDoesntHave('returnRequest', fn ($query) => $query->where('status', ApprovalStatus::Approved))
            ->get();
        $subOrder->commission_amount = Money::toDecimal(
            (int) $remaining->sum(fn (OrderItem $row) => Money::toKurus($row->commission_amount)),
        );

        if ($remaining->isEmpty()) {
            $subOrder->status = SubOrderStatus::Returned;
        }

        $subOrder->save();
    }
}
