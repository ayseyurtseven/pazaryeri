<?php

namespace App\Enums;

/** Satıcı başvurusu ve ürün onayı için ortak durumlar. */
enum ApprovalStatus: string
{
    case Pending = 'pending';
    case Approved = 'approved';
    case Rejected = 'rejected';

    public function label(): string
    {
        return match ($this) {
            self::Pending => 'Beklemede',
            self::Approved => 'Onaylı',
            self::Rejected => 'Reddedildi',
        };
    }
}
