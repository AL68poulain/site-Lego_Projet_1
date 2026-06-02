@extends('layouts.app')
@section('title', 'Ma collection')

@section('content')
<div class="page-header">
    <h1>📦 Ma collection</h1>
    <span style="color:#999">{{ $ownedSets->total() }} set(s)</span>
</div>

@if($ownedSets->isEmpty())
    <div class="empty-state">
        <div class="icon">📦</div>
        <p>Tu n'as pas encore ajouté de sets à ta collection.</p>
        <a href="/catalogue" class="btn btn-primary">Parcourir le catalogue</a>
    </div>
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
                <div class="card-actions">
                    <a href="/catalogue/{{ $set->id }}" class="btn btn-outline btn-sm" style="flex:1;text-align:center">Détails</a>
                    <form action="/collection/{{ $set->id }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-danger btn-sm" title="Retirer">✕</button>
                    </form>
                </div>
            </div>
        </div>
        @endforeach
    </div>
    <div class="pagination">{{ $ownedSets->links() }}</div>
@endif
@endsection
