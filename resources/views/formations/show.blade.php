
@extends('layouts.app')

@section('title', 'Détails de la formation')

@section('content')

<h2 class="mb-4">Détails de la formation</h2>

<div class="card">
    <div class="card-body">

        <h4 class="card-title">{{ $formation->nom }}</h4>

        <p><strong>Description :</strong>
            {{ $formation->description }}</p>

        <p><strong>Date de début :</strong>
            {{ $formation->date_debut }}</p>

        <p><strong>Durée :</strong>
            {{ $formation->duree_heures }} heures</p>

        <p><strong>Prix :</strong>
            {{ $formation->prix }} DH</p>

        <p><strong>Statut :</strong>
            {{ $formation->statut }}</p>

        <a href="{{ route('formations.index') }}"
           class="btn btn-secondary">
            Retour
        </a>

        <a href="{{ route('formations.edit', $formation) }}"
           class="btn btn-warning">
            Modifier
        </a>

    </div>
</div>

@endsection
