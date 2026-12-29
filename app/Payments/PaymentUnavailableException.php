<?php

namespace App\Payments;

use App\Exceptions\PaymentFailedException;

/** Sağlayıcıya ulaşılamadı; ödemenin sonucu henüz bilinmiyor. */
class PaymentUnavailableException extends PaymentFailedException {}
