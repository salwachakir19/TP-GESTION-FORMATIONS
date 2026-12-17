
@extends('layouts.app')

@section('title', 'Liste des formations')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Liste des formations</h2>

    <a href="{{ route('formations.create') }}" class="btn btn-primary">
        Ajouter une formation
    </a>
</div>
<form method="GET" action="{{ route('formations.index') }}" class="mb-3">
    <div class="input-group">
        <input type="text" name="recherche" class="form-control"
               placeholder="Rechercher une formation..."
               value="{{ $recherche ?? '' }}">
        <button class="btn btn-primary">Rechercher</button>
    </div>
</form>

<table class="table table-bordered table-striped">
    <thead class="table-dark">
        <tr>
            <th>ID</th>
            <th>Nom</th>
            <th>Date de début</th>
            <th>Durée (heures)</th>
            <th>Prix</th>
            <th>Statut</th>
            <th>Actions</th>
        </tr>
    </thead>

    <tbody>
        @forelse($formations as $formation)
            <tr>
                <td>{{ $formation->id }}</td>
                <td>{{ $formation->nom }}</td>
                <td>{{ $formation->date_debut }}</td>
                <td>{{ $formation->duree_heures }}</td>
                <td>{{ $formation->prix }}</td>
                <td>{{ $formation->statut }}</td>
                <td>
                    <a href="{{ route('formations.show', $formation) }}"
                       class="btn btn-info btn-sm">Voir</a>

                    <a href="{{ route('formations.edit', $formation) }}"
                       class="btn btn-warning btn-sm">Modifier</a>

                    <form action="{{ route('formations.destroy', $formation) }}"
                          method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')

                        <button type="submit" class="btn btn-danger btn-sm"
                                onclick="return confirm('Confirmer la suppression ?')">
                            Supprimer
                        </button>
                    </form>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="7" class="text-center">
                    Aucune formation disponible.
                </td>
            </tr>
        @endforelse
    </tbody>
</table>

{{ $formations->links() }}

@endsection
