
@extends('layouts.app')

@section('title', 'Modifier une formation')

@section('content')

<h2 class="mb-4">Modifier une formation</h2>

<form action="{{ route('formations.update', $formation) }}" method="POST">
    @csrf
    @method('PUT')

    @include('formations._form')

    <button type="submit" class="btn btn-primary">
        Mettre à jour
    </button>

    <a href="{{ route('formations.index') }}" class="btn btn-secondary">
        Annuler
    </a>
</form>

@endsection
