@extends('layouts.app')

@section('title', 'Inscription')

@section('content')
<div class="form-card">
    <h1>🚀 Inscription</h1>

    @if($errors->any())
        <div class="alert alert-error">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form action="/register" method="POST">
        @csrf
        <div class="form-group">
            <label for="name">Nom d'utilisateur</label>
            <input type="text" id="name" name="name" value="{{ old('name') }}" required autofocus>
            @error('name') <div class="form-error">{{ $message }}</div> @enderror
        </div>
        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" required>
            @error('email') <div class="form-error">{{ $message }}</div> @enderror
        </div>
        <div class="form-group">
            <label for="password">Mot de passe</label>
            <input type="password" id="password" name="password" required>
        </div>
        <div class="form-group">
            <label for="password_confirmation">Confirmer le mot de passe</label>
            <input type="password" id="password_confirmation" name="password_confirmation" required>
        </div>
        <button type="submit" class="btn btn-primary" style="width:100%;margin-top:.5rem">Créer mon compte</button>
    </form>

    <p style="text-align:center;margin-top:1.5rem;color:#999;font-size:.9rem">
        Déjà un compte ? <a href="/login" style="color:#f5c518">Connexion</a>
    </p>
</div>
@endsection
