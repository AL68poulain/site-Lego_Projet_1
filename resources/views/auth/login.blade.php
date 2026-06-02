@extends('layouts.app')

@section('title', 'Connexion')

@section('content')
<div class="form-card">
    <h1>🔐 Connexion</h1>

    @if($errors->any())
        <div class="alert alert-error">{{ $errors->first() }}</div>
    @endif

    <form action="/login" method="POST">
        @csrf
        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus>
            @error('email') <div class="form-error">{{ $message }}</div> @enderror
        </div>
        <div class="form-group">
            <label for="password">Mot de passe</label>
            <input type="password" id="password" name="password" required>
        </div>
        <div class="form-group" style="display:flex;align-items:center;gap:.5rem">
            <input type="checkbox" id="remember" name="remember" style="width:auto">
            <label for="remember" style="margin:0">Se souvenir de moi</label>
        </div>
        <button type="submit" class="btn btn-primary" style="width:100%;margin-top:.5rem">Se connecter</button>
    </form>

    <p style="text-align:center;margin-top:1.5rem;color:#999;font-size:.9rem">
        Pas encore de compte ? <a href="/register" style="color:#f5c518">Inscription</a>
    </p>
</div>
@endsection
