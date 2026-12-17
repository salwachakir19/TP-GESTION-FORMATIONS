@extends('layouts.app')

@section('title', 'Ajouter une formation')

@section('content')

<h2 class="mb-4">Ajouter une formation</h2>

<form action="{{ route('formations.store') }}" method="POST">
    @csrf

    @include('formations._form')

    <button type="submit" class="btn btn-primary">
        Enregistrer
    </button>

    <a href="{{ route('formations.index') }}" class="btn btn-secondary">
        Annuler
    </a>
</form>

@endsection