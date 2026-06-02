@extends('layouts.app')
@section('title', 'Profil de ' . $user->name)

@section('content')
{{-- Redirige vers la page profil centralisée --}}
@php
    header('Location: /profil/' . $user->id);
    exit;
@endphp
