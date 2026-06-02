@extends('layouts.app')
@section('title', 'Catalogue LEGO Star Wars')

@section('content')
<div class="page-header">
    <h1>🧱 Catalogue Star Wars</h1>
    @auth
        <a href="/catalogue/sync" class="btn btn-outline btn-sm">🔄 Synchroniser l'API</a>
    @endauth
</div>

{{-- Recherche --}}
<form action="/catalogue" method="GET" class="search-bar">
    <input type="text" name="search" placeholder="Rechercher un set, une référence..." value="{{ $search }}">
    <button type="submit" class="btn btn-primary">🔍 Rechercher</button>
    @if($search || $subTheme || $yearMin || $yearMax || $partsMin || $partsMax)
        <a href="/catalogue" class="btn btn-gray">✕ Effacer</a>
    @endif
</form>

{{-- Filtres avancés --}}
<form action="/catalogue" method="GET" class="filters">
    <input type="hidden" name="search" value="{{ $search }}">
    <div class="filters-grid">
        <div class="filter-group">
            <label>Sous-thème</label>
            <select name="sub_theme">
                <option value="">Tous</option>
                @foreach($subThemes as $st)
                    <option value="{{ $st }}" {{ $subTheme === $st ? 'selected' : '' }}>{{ $st }}</option>
                @endforeach
            </select>
        </div>
        <div class="filter-group">
            <label>Année min</label>
            <input type="number" name="year_min" value="{{ $yearMin }}" placeholder="1999" min="1999" max="2030">
        </div>
        <div class="filter-group">
            <label>Année max</label>
            <input type="number" name="year_max" value="{{ $yearMax }}" placeholder="2024" min="1999" max="2030">
        </div>
        <div class="filter-group">
            <label>Pièces min</label>
            <input type="number" name="parts_min" value="{{ $partsMin }}" placeholder="0">
        </div>
        <div class="filter-group">
            <label>Pièces max</label>
            <input type="number" name="parts_max" value="{{ $partsMax }}" placeholder="10000">
        </div>
        <div class="filter-group">
            <label>Trier par</label>
            <select name="sort">
                <option value="year_desc"       {{ $sort === 'year_desc'       ? 'selected' : '' }}>Année ↓</option>
                <option value="year_asc"        {{ $sort === 'year_asc'        ? 'selected' : '' }}>Année ↑</option>
                <option value="parts_desc"      {{ $sort === 'parts_desc'      ? 'selected' : '' }}>Pièces ↓</option>
                <option value="parts_asc"       {{ $sort === 'parts_asc'       ? 'selected' : '' }}>Pièces ↑</option>
                <option value="name_asc"        {{ $sort === 'name_asc'        ? 'selected' : '' }}>Nom A–Z</option>
                <option value="popularity_desc" {{ $sort === 'popularity_desc' ? 'selected' : '' }}>Popularité ↓</option>
            </select>
        </div>
        <div class="filter-group" style="display:flex;align-items:flex-end">
            <button type="submit" class="btn btn-primary" style="width:100%">Filtrer</button>
        </div>
    </div>
</form>

@if($localSets->isEmpty())
    <div class="empty-state">
        <div class="icon">🔭</div>
        <p>Aucun set trouvé. Synchronisez le catalogue pour commencer.</p>
        @auth
            <a href="/catalogue/sync" class="btn btn-primary">Synchroniser maintenant</a>
        @else
            <a href="/login" class="btn btn-primary">Se connecter pour synchroniser</a>
        @endauth
    </div>
@else
    <p style="color:#999;font-size:.85rem;margin-bottom:1rem">{{ $localSets->total() }} set(s) trouvé(s)</p>

    <div class="card-grid">
        @foreach($localSets as $set)
        <div class="card">
            @if($set->image_url)
                <img src="{{ $set->image_url }}" alt="{{ $set->name }}" loading="lazy">
            @else
                <div style="height:180px;background:#1a1a2e;display:flex;align-items:center;justify-content:center;font-size:3rem">🧱</div>
            @endif
            <div class="card-body">
                <div class="card-title">{{ $set->name }}</div>
                <div class="card-sub">{{ $set->set_num }}</div>

                @if($set->sub_theme && $set->sub_theme !== 'Star Wars')
                    <span class="badge badge-theme" style="margin-bottom:.5rem;display:inline-block">{{ $set->sub_theme }}</span>
                @endif

                <div style="display:flex;gap:.4rem;flex-wrap:wrap">
                    @if($set->year)    <span class="badge badge-year">{{ $set->year }}</span> @endif
                    @if($set->num_parts) <span class="badge badge-parts">{{ number_format($set->num_parts) }} pcs</span> @endif
                </div>

                <div class="card-actions">
                    <a href="/catalogue/{{ $set->id }}" class="btn btn-outline btn-sm" style="flex:1;text-align:center">Détails</a>
                    @auth
                        <form action="/favoris/{{ $set->id }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-sm {{ in_array($set->id, $favoriteIds) ? 'btn-primary' : 'btn-gray' }}" title="Favori">⭐</button>
                        </form>
                        <form action="/collection/{{ $set->id }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-sm {{ in_array($set->id, $ownedIds) ? 'btn-success' : 'btn-gray' }}" title="Je possède">📦</button>
                        </form>
                    @endauth
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <div class="pagination">{{ $localSets->links() }}</div>
@endif
@endsection
