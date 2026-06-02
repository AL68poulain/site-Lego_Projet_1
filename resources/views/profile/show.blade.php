@extends('layouts.app')
@section('title', 'Profil de ' . $user->name)

@section('content')
{{-- En-tête profil --}}
<div class="profile-header">
    <div class="avatar" style="width:80px;height:80px;font-size:2rem">
        @if($user->avatar)
            <img src="{{ $user->avatar_url }}" alt="{{ $user->name }}">
        @else
            {{ strtoupper(substr($user->name, 0, 1)) }}
        @endif
    </div>

    <div style="flex:1">
        <h1 style="font-size:1.8rem;color:#f5c518">{{ $user->name }}</h1>
        @if($user->bio)
            <p style="color:#ccc;margin-top:.4rem;font-size:.95rem">{{ $user->bio }}</p>
        @endif
        <p style="color:#666;font-size:.82rem;margin-top:.3rem">Membre depuis {{ $user->created_at->format('F Y') }}</p>
    </div>

    <div class="profile-stats">
        <div class="stat">
            <div class="stat-value">{{ $user->favorites()->count() }}</div>
            <div class="stat-label">Favoris</div>
        </div>
        <div class="stat">
            <div class="stat-value">{{ $user->ownedSets()->count() }}</div>
            <div class="stat-label">Collection</div>
        </div>
        <div class="stat">
            <div class="stat-value">{{ $user->followers()->count() }}</div>
            <div class="stat-label">Abonnés</div>
        </div>
        <div class="stat">
            <div class="stat-value">{{ $user->following()->count() }}</div>
            <div class="stat-label">Abonnements</div>
        </div>
    </div>

    <div style="display:flex;gap:.6rem;flex-direction:column;align-items:flex-end">
        @auth
            @if(Auth::id() === $user->id)
                <a href="/profil/modifier" class="btn btn-outline btn-sm">✏️ Modifier mon profil</a>
            @else
                <form action="/suivre/{{ $user->id }}" method="POST">
                    @csrf
                    <button type="submit" class="btn {{ $isFollowing ? 'btn-gray' : 'btn-primary' }} btn-sm">
                        {{ $isFollowing ? '✓ Suivi' : '+ Suivre' }}
                    </button>
                </form>
            @endif
        @endauth
    </div>
</div>

{{-- Onglets --}}
<div class="tabs">
    <a href="#favoris" class="tab active" onclick="showTab('favoris',this)">⭐ Favoris ({{ $user->favorites()->count() }})</a>
    <a href="#collection" class="tab" onclick="showTab('collection',this)">📦 Collection ({{ $user->ownedSets()->count() }})</a>
</div>

{{-- Favoris --}}
<div id="tab-favoris">
    @if($favorites->isEmpty())
        <div class="empty-state"><div class="icon">☆</div><p>Aucun favori pour l'instant.</p></div>
    @else
        <div class="card-grid">
            @foreach($favorites as $set)
            <div class="card">
                @if($set->image_url)
                    <img src="{{ $set->image_url }}" alt="{{ $set->name }}" loading="lazy">
                @else
                    <div style="height:180px;background:#1a1a2e;display:flex;align-items:center;justify-content:center;font-size:3rem">🧱</div>
                @endif
                <div class="card-body">
                    <div class="card-title">{{ $set->name }}</div>
                    <div class="card-sub">{{ $set->set_num }}</div>
                    <div style="display:flex;gap:.4rem;flex-wrap:wrap">
                        @if($set->year) <span class="badge badge-year">{{ $set->year }}</span> @endif
                        @if($set->num_parts) <span class="badge badge-parts">{{ number_format($set->num_parts) }} pcs</span> @endif
                    </div>
                    <a href="/catalogue/{{ $set->id }}" class="btn btn-outline btn-sm" style="margin-top:.8rem;display:block;text-align:center">Détails</a>
                </div>
            </div>
            @endforeach
        </div>
        <div class="pagination">{{ $favorites->links() }}</div>
    @endif
</div>

{{-- Collection --}}
<div id="tab-collection" style="display:none">
    @if($ownedSets->isEmpty())
        <div class="empty-state"><div class="icon">📦</div><p>Aucun set dans la collection.</p></div>
    @else
        <div class="card-grid">
            @foreach($ownedSets as $set)
            <div class="card">
                @if($set->image_url)
                    <img src="{{ $set->image_url }}" alt="{{ $set->name }}" loading="lazy">
                @else
                    <div style="height:180px;background:#1a1a2e;display:flex;align-items:center;justify-content:center;font-size:3rem">🧱</div>
                @endif
                <div class="card-body">
                    <div class="card-title">{{ $set->name }}</div>
                    <div class="card-sub">{{ $set->set_num }}</div>
                    <div style="display:flex;gap:.4rem;flex-wrap:wrap">
                        @if($set->year) <span class="badge badge-year">{{ $set->year }}</span> @endif
                        @if($set->num_parts) <span class="badge badge-parts">{{ number_format($set->num_parts) }} pcs</span> @endif
                    </div>
                    <a href="/catalogue/{{ $set->id }}" class="btn btn-outline btn-sm" style="margin-top:.8rem;display:block;text-align:center">Détails</a>
                </div>
            </div>
            @endforeach
        </div>
        <div class="pagination">{{ $ownedSets->links() }}</div>
    @endif
</div>

<script>
function showTab(name, el) {
    event.preventDefault();
    document.querySelectorAll('[id^="tab-"]').forEach(t => t.style.display = 'none');
    document.querySelectorAll('.tab').forEach(t => t.classList.remove('active'));
    document.getElementById('tab-' + name).style.display = 'block';
    el.classList.add('active');
}
</script>
@endsection
