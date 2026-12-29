@props(['status'])
<span @class([
    'badge',
    'ok' => in_array($status->value, ['approved', 'delivered', 'paid'], true),
    'bad' => in_array($status->value, ['rejected', 'cancelled', 'returned', 'refunded', 'failed'], true),
])>{{ $status->label() }}</span>
