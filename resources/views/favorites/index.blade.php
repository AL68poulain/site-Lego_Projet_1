@extends('layouts.app')

@section('title', 'Mes favoris')

@section('content')
<div class="page-header">
    <h1>⭐ Mes favoris</h1>
    <span style="color:#999">{{ $favorites->total() }} set(s)</span>
</div>

@if($favorites->isEmpty())
    <div class="empty-state">
        <div class="icon">☆</div>
        <p>Vous n'avez pas encore de favoris.</p>
        <a href="/catalogue" class="btn btn-primary">Parcourir le catalogue</a>
    </div>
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
                    <div style="display:flex;justify-content:space-between;align-items:start;gap:.5rem">
                        <div class="card-title">{{ $set->name }}</div>
                        <form action="/favoris/{{ $set->id }}" method="POST">
                            @csrf
                            <button type="submit" class="btn-fav" title="Retirer">⭐</button>
                        </form>
                    </div>
                    <div class="card-sub">{{ $set->set_num }}</div>
                    <div style="display:flex;gap:.5rem;flex-wrap:wrap">
                        @if($set->year) <span class="badge badge-year">{{ $set->year }}</span> @endif
                        @if($set->num_parts) <span class="badge badge-parts">{{ number_format($set->num_parts) }} pièces</span> @endif
                    </div>
                    <a href="/catalogue/{{ $set->id }}" class="btn btn-outline btn-sm" style="margin-top:.8rem;display:block;text-align:center">Détails</a>
                </div>
            </div>
        @endforeach
    </div>
    <div class="pagination">{{ $favorites->links() }}</div>
@endif
@endsection
