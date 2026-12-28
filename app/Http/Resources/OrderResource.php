<?php

namespace App\Http\Resources;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin Order */
class OrderResource extends JsonResource
{
    /** @return array<string, mixed> */
    public function toArray(Request $request): array
    {
        return [
            'order_number' => $this->order_number,
            'payment_status' => $this->payment_status->value,
            'subtotal' => $this->subtotal,
            'discount' => $this->discount,
            'shipping' => $this->shipping,
            'total' => $this->total,
            'address' => $this->address,
            'created_at' => $this->created_at?->toIso8601String(),
            'sub_orders' => $this->whenLoaded('subOrders', fn () => $this->subOrders->map(fn ($subOrder) => [
                'id' => $subOrder->id,
                'seller' => $subOrder->seller->store_name,
                'status' => $subOrder->status->value,
                'status_label' => $subOrder->status->label(),
                'cargo_company' => $subOrder->cargo_company,
                'tracking_number' => $subOrder->tracking_number,
                'items' => $subOrder->items->map->only(['product_name', 'price', 'quantity'])->values(),
            ])),
        ];
    }
}
