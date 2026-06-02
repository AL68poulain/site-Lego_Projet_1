@extends('layouts.app')
@section('title', $legoSet->name)

@section('content')
<a href="/catalogue" style="color:#f5c518;text-decoration:none;display:inline-flex;align-items:center;gap:.4rem;margin-bottom:1.5rem">← Retour au catalogue</a>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:2rem;align-items:start;margin-bottom:2rem">
    {{-- Image --}}
    <div>
        @if($legoSet->image_url)
            <img src="{{ $legoSet->image_url }}" alt="{{ $legoSet->name }}" style="width:100%;border-radius:12px;background:#fff;padding:1rem">
        @else
            <div style="height:300px;background:#16213e;border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:5rem;border:1px solid #2a2a4a">🧱</div>
        @endif

        {{-- Note moyenne --}}
        <div style="background:#16213e;border:1px solid #2a2a4a;border-radius:10px;padding:1rem;margin-top:1rem;text-align:center">
            @php $avg = $legoSet->average_rating; $count = $legoSet->ratings_count; @endphp
            <div style="font-size:2rem;font-weight:800;color:#f5c518">{{ $avg > 0 ? $avg : '—' }}</div>
            <div style="display:flex;justify-content:center;gap:3px;margin:.3rem 0">
                @for($i=1;$i<=5;$i++)
                    <span style="font-size:1.3rem;color:{{ $i <= round($avg) ? '#f5c518' : '#333' }}">★</span>
                @endfor
            </div>
            <div style="color:#999;font-size:.82rem">{{ $count }} avis</div>
        </div>
    </div>

    {{-- Infos --}}
    <div style="background:#16213e;border:1px solid #2a2a4a;border-radius:12px;padding:2rem">
        <h1 style="font-size:1.6rem;color:#f5c518;margin-bottom:.4rem">{{ $legoSet->name }}</h1>
        <p style="color:#999;margin-bottom:1.2rem;font-size:.9rem">Réf. {{ $legoSet->set_num }}</p>

        @if($legoSet->sub_theme && $legoSet->sub_theme !== 'Star Wars')
            <span class="badge badge-theme" style="margin-bottom:1rem;display:inline-block">{{ $legoSet->sub_theme }}</span>
        @endif

        <table style="width:100%;border-collapse:collapse;margin-bottom:1.5rem">
            @if($legoSet->year)
            <tr>
                <td style="padding:.6rem 0;color:#999;border-bottom:1px solid #2a2a4a">Année</td>
                <td style="padding:.6rem 0;border-bottom:1px solid #2a2a4a;text-align:right">{{ $legoSet->year }}</td>
            </tr>
            @endif
            @if($legoSet->num_parts)
            <tr>
                <td style="padding:.6rem 0;color:#999;border-bottom:1px solid #2a2a4a">Pièces</td>
                <td style="padding:.6rem 0;border-bottom:1px solid #2a2a4a;text-align:right">{{ number_format($legoSet->num_parts) }}</td>
            </tr>
            @endif
            <tr>
                <td style="padding:.6rem 0;color:#999">Favoris</td>
                <td style="padding:.6rem 0;text-align:right">{{ $legoSet->favoritedBy()->count() }} ❤️</td>
            </tr>
        </table>

        @auth
            {{-- Boutons favoris / collection --}}
            <div style="display:flex;gap:.8rem;margin-bottom:1rem">
                <form action="/favoris/{{ $legoSet->id }}" method="POST" style="flex:1">
                    @csrf
                    <button type="submit" class="btn {{ $isFavorite ? 'btn-primary' : 'btn-outline' }}" style="width:100%">
                        {{ $isFavorite ? '⭐ En favori' : '☆ Ajouter aux favoris' }}
                    </button>
                </form>
                <form action="/collection/{{ $legoSet->id }}" method="POST" style="flex:1">
                    @csrf
                    <button type="submit" class="btn {{ $isOwned ? 'btn-success' : 'btn-gray' }}" style="width:100%">
                        {{ $isOwned ? '📦 Je le possède' : '📦 Je le possède ?' }}
                    </button>
                </form>
            </div>

            {{-- Notation --}}
            <div style="background:#0f1e3a;border:1px solid #2a2a4a;border-radius:10px;padding:1rem">
                <p style="font-size:.9rem;color:#ccc;margin-bottom:.8rem">Ta note :</p>
                <form action="/catalogue/{{ $legoSet->id }}/note" method="POST" style="display:flex;align-items:center;gap:1rem">
                    @csrf
                    <div style="display:flex;gap:4px">
                        @for($i=1;$i<=5;$i++)
                            <label style="cursor:pointer;font-size:1.6rem;color:{{ $userRating && $i <= $userRating ? '#f5c518' : '#444' }}">
                                <input type="radio" name="value" value="{{ $i }}" style="display:none" {{ $userRating == $i ? 'checked' : '' }}>
                                ★
                            </label>
                        @endfor
                    </div>
                    <button type="submit" class="btn btn-primary btn-sm">Noter</button>
                </form>
            </div>
        @else
            <a href="/login" class="btn btn-primary" style="display:block;text-align:center">Connectez-vous pour interagir</a>
        @endauth

        {{-- Lien Rebrickable --}}
        <a href="https://rebrickable.com/sets/{{ $legoSet->set_num }}" target="_blank"
           style="display:block;text-align:center;margin-top:1rem;color:#999;font-size:.85rem;text-decoration:none">
            🔗 Voir sur Rebrickable ↗
        </a>
    </div>
</div>

{{-- Commentaires --}}
<div>
    <div class="section-title">💬 Commentaires ({{ $legoSet->comments->count() }})</div>

    @auth
        <form action="/catalogue/{{ $legoSet->id }}/commentaires" method="POST" style="margin-bottom:1.5rem">
            @csrf
            <div class="form-group">
                <textarea name="content" rows="3" placeholder="Partagez votre avis sur ce set..." style="resize:vertical"></textarea>
                @error('content') <div class="form-error">{{ $message }}</div> @enderror
            </div>
            <button type="submit" class="btn btn-primary">Publier</button>
        </form>
    @endauth

    @forelse($legoSet->comments as $comment)
        <div class="comment">
            <div class="comment-header">
                <div class="comment-author">
                    <div class="avatar" style="width:32px;height:32px;font-size:.85rem">
                        @if($comment->user->avatar)
                            <img src="{{ $comment->user->avatar_url }}" alt="">
                        @else
                            {{ strtoupper(substr($comment->user->name, 0, 1)) }}
                        @endif
                    </div>
                    <a href="/profil/{{ $comment->user->id }}" style="color:#f5c518;text-decoration:none">{{ $comment->user->name }}</a>
                </div>
                <div style="display:flex;align-items:center;gap:.8rem">
                    <span class="comment-date">{{ $comment->created_at->diffForHumans() }}</span>
                    @if(Auth::id() === $comment->user_id)
                        <form action="/commentaires/{{ $comment->id }}" method="POST">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">Supprimer</button>
                        </form>
                    @endif
                </div>
            </div>
            <p style="color:#ccc;font-size:.92rem;line-height:1.5">{{ $comment->content }}</p>
        </div>
    @empty
        <p style="color:#666;text-align:center;padding:2rem">Aucun commentaire pour l'instant. Sois le premier !</p>
    @endforelse
</div>

<script>
// Interaction étoiles au survol
document.querySelectorAll('.stars-rating label').forEach((label, idx, labels) => {
    label.addEventListener('mouseover', () => {
        labels.forEach((l, i) => l.style.color = i <= idx ? '#f5c518' : '#444');
    });
});
</script>
@endsection
