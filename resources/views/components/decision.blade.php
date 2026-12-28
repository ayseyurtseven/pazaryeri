{{-- Onayla / reddet formu --}}
@props(['action', 'approve' => 'Onayla', 'reject' => 'Reddet', 'reason' => false])
<div class="row">
    @if ($approve)
        <form method="POST" action="{{ $action }}">@csrf @method('PATCH')<input type="hidden" name="approve" value="1"><button class="primary-button">{{ $approve }}</button></form>
    @endif
    @if ($reject)
        <form class="row" method="POST" action="{{ $action }}">@csrf @method('PATCH')<input type="hidden" name="approve" value="0">
            @if ($reason) <input class="input" style="width:220px" name="reason" maxlength="500" placeholder="Red nedeni" aria-label="Red nedeni" required> @endif
            <button class="ghost-button danger">{{ $reject }}</button>
        </form>
    @endif
</div>
