<x-panel title="Kullanıcılar">
    <form class="row card" style="justify-content:flex-start" method="GET"><input class="input" style="max-width:320px" name="q" value="{{ request()->string('q') }}" placeholder="Ad veya e-posta" aria-label="Ad veya e-posta"><button class="ghost-button">Ara</button></form>
    <div class="card table-wrap"><table class="table">
        <thead><tr><th>Ad</th><th>E-posta</th><th>Rol</th><th class="num">Sipariş</th><th>Kayıt</th></tr></thead>
        <tbody>@foreach ($users as $user)<tr><td>{{ $user->name }}</td><td>{{ $user->email }}</td><td>{{ $user->role->label() }}</td><td class="num">{{ $user->orders_count }}</td><td>{{ $user->created_at?->format('d.m.Y') }}</td></tr>@endforeach</tbody>
    </table></div>
    <div class="pager">{{ $users->links() }}</div>
</x-panel>
