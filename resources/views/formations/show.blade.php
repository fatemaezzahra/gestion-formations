@extends('layouts.app')

@section('title', 'Détails de la formation')

@section('content')
<div class="card shadow">
    <div class="card-header bg-info text-white">
        <h4>Détails de la formation</h4>
    </div>

    <div class="card-body">
        <h3>{{ $formation->nom }}</h3>
        <hr>

        <p><strong>Description :</strong> {{ $formation->description }}</p>
        <p><strong>Date de début :</strong> {{ $formation->date_debut }}</p>
        <p><strong>Durée :</strong> {{ $formation->duree_heures }} heures</p>
        <p><strong>Prix :</strong> {{ $formation->prix }} DH</p>
        <p><strong>Statut :</strong> {{ $formation->statut }}</p>

        <a href="{{ route('formations.index') }}" class="btn btn-secondary">Retour</a>

        <a href="{{ route('formations.edit', $formation->id) }}" class="btn btn-warning">Modifier</a>
    </div>
</div>
@endsection