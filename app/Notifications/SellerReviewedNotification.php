<?php

namespace App\Notifications;

use App\Models\Seller;

class SellerReviewedNotification extends MarketplaceNotification
{
    public function __construct(public Seller $seller) {}

    public function title(): string
    {
        return $this->seller->isApproved() ? 'Mağazan onaylandı' : 'Mağaza başvurun reddedildi';
    }

    public function body(): string
    {
        return $this->seller->isApproved()
            ? $this->seller->store_name.' artık ARMA\'da satış yapabilir. İlk ürününü ekleyebilirsin.'
            : 'Neden: '.($this->seller->rejection_reason ?: 'belirtilmedi').' Bilgilerini düzeltip yeniden başvurabilirsin.';
    }

    public function url(): string
    {
        return $this->seller->isApproved() ? route('seller.dashboard') : route('seller.apply');
    }
}
