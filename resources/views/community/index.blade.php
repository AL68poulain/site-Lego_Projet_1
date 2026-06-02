@extends('layouts.app')
@section('title', 'Communauté')

@section('content')
<div class="page-header">
    <h1>👥 Communauté</h1>
</div>

<div style="display:grid;grid-template-columns:2fr 1fr;gap:2rem;align-items:start">

    {{-- Liste des membres --}}
    <div>
        <div class="section-title">Membres ({{ $users->total() }})</div>
        @if($users->isEmpty())
            <div class="empty-state"><div class="icon">👤</div><p>Aucun membre pour l'instant.</p></div>
        @else
            <div class="user-list">
                @foreach($users as $member)
                <div class="user-card">
                    <div class="user-info">
                        <div class="avatar" style="width:48px;height:48px;font-size:1.2rem">
                            @if($member->avatar)
                                <img src="{{ $member->avatar_url }}" alt="">
                            @else
                                {{ strtoupper(substr($member->name, 0, 1)) }}
                            @endif
                        </div>
                        <div>
                            <div style="font-weight:600">{{ $member->name }}</div>
                            <div style="color:#999;font-size:.82rem">
                                ⭐ {{ $member->favorites_count }} favori(s) &nbsp;·&nbsp;
                                👥 {{ $member->followers()->count() }} abonné(s)
                            </div>
                        </div>
                    </div>
                    <div style="display:flex;gap:.5rem;align-items:center">
                        @auth
                            @if(Auth::id() !== $member->id)
                                <form action="/suivre/{{ $member->id }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-sm {{ Auth::user()->isFollowing($member) ? 'btn-gray' : 'btn-outline' }}">
                                        {{ Auth::user()->isFollowing($member) ? '✓ Suivi' : '+ Suivre' }}
                                    </button>
                                </form>
                            @endif
                        @endauth
                        <a href="/profil/{{ $member->id }}" class="btn btn-outline btn-sm">Voir le profil</a>
                    </div>
                </div>
                @endforeach
            </div>
            <div class="pagination">{{ $users->links() }}</div>
        @endif
    </div>

    {{-- Top 10 sets --}}
    <div>
        <div class="section-title">🏆 Top 10 des sets</div>
        @if($topSets->isEmpty())
            <p style="color:#666;font-size:.85rem">Aucune donnée pour l'instant.</p>
        @else
            <div class="top-list">
                @foreach($topSets as $i => $set)
                <a href="/catalogue/{{ $set->id }}" style="text-decoration:none;color:inherit">
                    <div class="top-item">
                        <div class="top-rank">#{{ $i + 1 }}</div>
                        @if($set->image_url)
                            <img src="{{ $set->image_url }}" alt="" class="top-img">
                        @else
                            <div class="top-img" style="display:flex;align-items:center;justify-content:center;font-size:1.5rem">🧱</div>
                        @endif
                        <div class="top-info">
                            <div class="top-name">{{ $set->name }}</div>
                            <div class="top-meta">⭐ {{ $set->favorited_by_count }} favoris · {{ $set->year }}</div>
                        </div>
                    </div>
                </a>
                @endforeach
            </div>
        @endif
    </div>

</div>
@endsection
