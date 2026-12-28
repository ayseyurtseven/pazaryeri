<?php

namespace App\Notifications;

use App\Enums\SubOrderStatus;
use App\Models\SubOrder;

class SubOrderStatusNotification extends MarketplaceNotification
{
    public function __construct(public SubOrder $subOrder) {}

    public function title(): string
    {
        return 'Sipariş durumu: '.$this->subOrder->status->label();
    }

    public function body(): string
    {
        return $this->subOrder->seller->store_name.' mağazasından aldığın ürünlerin durumu: '.$this->subOrder->status->label().'.'
            .($this->subOrder->status === SubOrderStatus::Shipped ? " Kargo: {$this->subOrder->cargo_company}, takip no: {$this->subOrder->tracking_number}." : '');
    }

    public function url(): string
    {
        return route('orders.show', $this->subOrder->order);
    }
}
