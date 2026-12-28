<?php

namespace App\Notifications;

use App\Models\ReturnRequest;

class ReturnRequestedNotification extends MarketplaceNotification
{
    public function __construct(public ReturnRequest $return) {}

    public function title(): string
    {
        return 'Yeni iade talebi';
    }

    public function body(): string
    {
        return $this->return->orderItem->product_name.' için iade talebi açıldı: '.$this->return->reason;
    }

    public function url(): string
    {
        return route('seller.returns.index');
    }
}
