@extends('layouts.app')

@section('title', 'Liste des formations')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Liste des formations</h2>

    <a href="{{ route('formations.create') }}" class="btn btn-success">
        + Ajouter une formation
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif


<form method="GET" action="{{ route('formations.index') }}" class="mb-3">
    <div class="input-group">
        <input type="text" name="recherche" class="form-control"
               placeholder="Rechercher une formation..."
               value="{{ $recherche ?? '' }}">
        <button class="btn btn-primary">Rechercher</button>
    </div>
</form>


<div class="card shadow-sm">
    <div class="card-body table-responsive">

        <table class="table table-striped table-hover">
            <thead class="table-primary">
                <tr>
                    <th>ID</th>
                    <th>Nom</th>
                    <th>Date début</th>
                    <th>Durée</th>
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
                        <td>{{ $formation->duree_heures }} h</td>
                        <td>{{ $formation->prix }} DH</td>

                        <td>
                            <span class="badge bg-info text-dark">
                                {{ $formation->statut }}
                            </span>
                        </td>

                        <td class="text-nowrap">
                            <a href="{{ route('formations.show', $formation->id) }}"
                               class="btn btn-info btn-sm">
                                Voir
                            </a>

                            <a href="{{ route('formations.edit', $formation->id) }}"
                               class="btn btn-warning btn-sm">
                                Modifier
                            </a>

                            <form action="{{ route('formations.destroy', $formation->id) }}"
                                  method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')

                                <button type="submit" class="btn btn-danger btn-sm"
                                        onclick="return confirm('Voulez-vous supprimer cette formation ?')">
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

    </div>
</div>

@endsection