<x-panel title="Hakedişler">
    <form class="card row" style="justify-content:flex-start" method="POST" action="{{ route('admin.payouts.generate') }}">@csrf
        <label>Ay <input class="input" style="width:180px" type="month" name="period" value="{{ now()->format('Y-m') }}" required></label><button class="primary-button">Hesapla</button></form>
    <div class="card table-wrap"><table class="table">
        <thead><tr><th>Dönem</th><th>Mağaza</th><th class="num">Ciro</th><th class="num">Komisyon</th><th class="num">Net</th><th>Ödeme</th></tr></thead>
        <tbody>
            @forelse ($payouts as $payout)
                <tr><td>{{ $payout->period }}</td><td>{{ $payout->seller->store_name }}</td><td class="num">{{ \App\Support\Money::format($payout->gross) }}</td><td class="num">{{ \App\Support\Money::format($payout->commission) }}</td><td class="num">{{ \App\Support\Money::format($payout->net) }}</td>
                    <td>@if ($payout->paid_at) {{ $payout->paid_at->format('d.m.Y') }} @else <form method="POST" action="{{ route('admin.payouts.pay', $payout) }}">@csrf @method('PATCH')<button class="ghost-button">Ödendi yap</button></form> @endif</td></tr>
            @empty
                <tr><td colspan="6">Bir ay seçip hesapla.</td></tr>
            @endforelse
        </tbody>
    </table></div>
    <div class="pager">{{ $payouts->links() }}</div>
</x-panel>
