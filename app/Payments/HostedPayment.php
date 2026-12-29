<?php

namespace App\Payments;

final readonly class HostedPayment
{
    public function __construct(public string $token, public string $url) {}
}
