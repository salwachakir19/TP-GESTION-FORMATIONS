
<div class="mb-3">
    <label class="form-label">Nom</label>
    <input type="text" name="nom" class="form-control"
           value="{{ old('nom', $formation->nom ?? '') }}">
    @error('nom')
        <div class="text-danger">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label class="form-label">Description</label>
    <textarea name="description" class="form-control">{{ old('description', $formation->description ?? '') }}</textarea>
    @error('description')
        <div class="text-danger">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label class="form-label">Date de début</label>
    <input type="date" name="date_debut" class="form-control"
           value="{{ old('date_debut', $formation->date_debut ?? '') }}">
    @error('date_debut')
        <div class="text-danger">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label class="form-label">Durée (heures)</label>
    <input type="number" name="duree_heures" class="form-control"
           value="{{ old('duree_heures', $formation->duree_heures ?? '') }}">
    @error('duree_heures')
        <div class="text-danger">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label class="form-label">Prix</label>
    <input type="number" step="0.01" name="prix" class="form-control"
           value="{{ old('prix', $formation->prix ?? '') }}">
    @error('prix')
        <div class="text-danger">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label class="form-label">Statut</label>
    <select name="statut" class="form-select">
        @foreach(['Planifiée', 'En cours', 'Terminée'] as $statut)
            <option value="{{ $statut }}"
                {{ old('statut', $formation->statut ?? 'Planifiée') == $statut ? 'selected' : '' }}>
                {{ $statut }}
            </option>
        @endforeach
    </select>
    @error('statut')
        <div class="text-danger">{{ $message }}</div>
    @enderror
</div>
