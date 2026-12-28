@props(['rating', 'count' => null])
@if ($rating)
    <span class="small"><span class="stars" aria-hidden="true">{{ str_repeat('★', (int) round($rating)) }}{{ str_repeat('☆', 5 - (int) round($rating)) }}</span>
    {{ number_format((float) $rating, 1, ',', '') }}@if ($count !== null) ({{ $count }})@endif</span>
@endif
