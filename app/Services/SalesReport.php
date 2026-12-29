<?php

namespace App\Services;

use App\Actions\Sellers\GeneratePayoutsAction;
use App\Enums\PaymentStatus;
use App\Enums\SubOrderStatus;
use App\Models\Order;
use App\Models\Seller;
use App\Models\SubOrder;
use App\Models\User;
use App\Support\Money;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class SalesReport
{
    /** @return array<string, mixed> */
    public function platform(): array
    {
        $paid = Order::query()->where('payment_status', PaymentStatus::Paid);

        return [
            'revenue' => (string) (clone $paid)->sum('total'),
            'refunded' => (string) Order::query()->sum('refunded_total'),
            'commission' => (string) SubOrder::query()->paid()->sum('commission_amount'),
            'orders' => (clone $paid)->count(),
            'todayRevenue' => (string) (clone $paid)->whereDate('created_at', today())->sum('total'),
            'newUsers' => User::query()->where('created_at', '>=', now()->subDays(7))->count(),
        ];
    }

    /** @return Collection<int, array{day: string, revenue: float, orders: int}> Son 30 gün, satış olmayan günler dahil */
    public function daily(): Collection
    {
        $rows = Order::query()->toBase()
            ->where('payment_status', PaymentStatus::Paid->value)
            ->where('created_at', '>=', today()->subDays(29))
            ->selectRaw('DATE(created_at) as day, SUM(total) as revenue, COUNT(*) as orders')
            ->groupBy('day')->get()->keyBy('day');

        return collect(range(29, 0))->map(function (int $ago) use ($rows) {
            $day = today()->subDays($ago)->toDateString();
            $row = $rows->get($day);

            return ['day' => $day, 'revenue' => (float) ($row->revenue ?? 0), 'orders' => (int) ($row->orders ?? 0)];
        });
    }

    /** @return Collection<int, \stdClass> */
    public function topProducts(int $limit = 10): Collection
    {
        return DB::table('order_items')
            ->join('sub_orders', 'sub_orders.id', '=', 'order_items.sub_order_id')
            ->join('product_variants', 'product_variants.id', '=', 'order_items.variant_id')
            ->join('products', 'products.id', '=', 'product_variants.product_id')
            ->join('orders', 'orders.id', '=', 'sub_orders.order_id')
            ->whereIn('orders.payment_status', [PaymentStatus::Paid->value, PaymentStatus::Refunded->value])
            ->whereNotIn('sub_orders.status', [SubOrderStatus::Cancelled->value, SubOrderStatus::Returned->value])
            ->groupBy('products.id', 'products.name')
            ->selectRaw('products.name as name, SUM(order_items.quantity) as sold, SUM(order_items.quantity * order_items.price) as revenue')
            ->orderByDesc('sold')->limit($limit)->get();
    }

    /** @return array{gross: int, commission: int, net: int, waiting: int, months: Collection<string, array{gross: int, commission: int, net: int}>} Tutarlar kuruş */
    public function sellerEarnings(Seller $seller): array
    {
        $subOrders = $seller->subOrders()->paid()->with('items.returnRequest')
            ->whereNotIn('status', [SubOrderStatus::Cancelled, SubOrderStatus::Returned])->get();
        $sum = function (Collection $rows): array {
            $gross = (int) $rows->sum(fn (SubOrder $row) => GeneratePayoutsAction::grossOf($row));
            $commission = (int) $rows->sum(fn (SubOrder $row) => Money::toKurus($row->commission_amount));

            return ['gross' => $gross, 'commission' => $commission, 'net' => $gross - $commission];
        };
        [$delivered, $open] = $subOrders->partition(fn (SubOrder $row) => $row->status === SubOrderStatus::Delivered);

        return [
            ...$sum($delivered),
            'waiting' => $sum($open)['net'],
            'months' => $delivered->groupBy(fn (SubOrder $row) => $row->delivered_at?->format('Y-m') ?? '-')->map($sum)->sortKeysDesc(),
        ];
    }
}
