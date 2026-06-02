@extends('layouts.app')
@section('title', 'Modifier mon profil')

@section('content')
<div class="form-card" style="max-width:520px">
    <h1>✏️ Mon profil</h1>

    @if($errors->any())
        <div class="alert alert-error">
            @foreach($errors->all() as $e) <div>{{ $e }}</div> @endforeach
        </div>
    @endif

    <form action="/profil/modifier" method="POST" enctype="multipart/form-data">
        @csrf

        {{-- Avatar actuel --}}
        <div style="text-align:center;margin-bottom:1.5rem">
            <div class="avatar" style="width:80px;height:80px;font-size:2rem;margin:0 auto .8rem">
                @if($user->avatar)
                    <img src="{{ $user->avatar_url }}" alt="">
                @else
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                @endif
            </div>
        </div>

        <div class="form-group">
            <label>Photo de profil</label>
            <input type="file" name="avatar" accept="image/*">
            <p style="color:#666;font-size:.78rem;margin-top:.3rem">JPG, PNG, max 2 Mo</p>
        </div>

        <div class="form-group">
            <label>Nom d'utilisateur</label>
            <input type="text" name="name" value="{{ old('name', $user->name) }}" required>
            @error('name') <div class="form-error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label>Bio <span style="color:#666">(max 500 caractères)</span></label>
            <textarea name="bio" rows="4" maxlength="500" placeholder="Parle de ta passion LEGO...">{{ old('bio', $user->bio) }}</textarea>
            @error('bio') <div class="form-error">{{ $message }}</div> @enderror
        </div>

        <div style="display:flex;gap:.8rem">
            <button type="submit" class="btn btn-primary" style="flex:1">Enregistrer</button>
            <a href="/profil/{{ $user->id }}" class="btn btn-gray" style="flex:1;text-align:center">Annuler</a>
        </div>
    </form>
</div>
@endsection
