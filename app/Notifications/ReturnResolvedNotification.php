<?php

namespace App\Notifications;

use App\Enums\ApprovalStatus;
use App\Models\ReturnRequest;
use App\Support\Money;

class ReturnResolvedNotification extends MarketplaceNotification
{
    public function __construct(public ReturnRequest $return) {}

    public function title(): string
    {
        return $this->return->status === ApprovalStatus::Approved ? 'İade talebin onaylandı' : 'İade talebin reddedildi';
    }

    public function body(): string
    {
        return $this->return->status === ApprovalStatus::Approved
            ? $this->return->orderItem->product_name.' için '.Money::format($this->return->refund_amount).' iade edilecek.'
            : $this->return->orderItem->product_name.' iadesi reddedildi. '.$this->return->seller_note;
    }

    public function url(): string
    {
        return route('orders.show', $this->return->orderItem->subOrder->order);
    }
}
