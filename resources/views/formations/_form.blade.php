<div class="mb-3">
    <label class="form-label">Nom de la formation</label>
    <input type="text" name="nom" class="form-control"
           value="{{ old('nom', $formation->nom ?? '') }}" required>

    @error('nom')
        <div class="text-danger">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label class="form-label">Description</label>
    <textarea name="description" class="form-control" rows="4"
              required>{{ old('description', $formation->description ?? '') }}</textarea>

    @error('description')
        <div class="text-danger">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label class="form-label">Date de début</label>
    <input type="date" name="date_debut" class="form-control"
           value="{{ old('date_debut', $formation->date_debut ?? '') }}" required>

    @error('date_debut')
        <div class="text-danger">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label class="form-label">Durée en heures</label>
    <input type="number" name="duree_heures" min="1" class="form-control"
           value="{{ old('duree_heures', $formation->duree_heures ?? '') }}" required>

    @error('duree_heures')
        <div class="text-danger">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label class="form-label">Prix en DH</label>
    <input type="number" name="prix" min="0" step="0.01" class="form-control"
           value="{{ old('prix', $formation->prix ?? '') }}" required>

    @error('prix')
        <div class="text-danger">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label class="form-label">Statut</label>
    <select name="statut" class="form-select" required>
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

<button type="submit" class="btn btn-primary">{{ $bouton }}</button>

<a href="{{ route('formations.index') }}" class="btn btn-secondary">
    Annuler
</a>