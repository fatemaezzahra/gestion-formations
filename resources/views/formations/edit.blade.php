@extends('layouts.app')

@section('title', 'Modifier une formation')

@section('content')
<div class="card shadow">
    <div class="card-header bg-warning">
        <h4>Modifier la formation</h4>
    </div>

    <div class="card-body">
        <form action="{{ route('formations.update', $formation->id) }}" method="POST">
            @csrf
            @method('PUT')

            @include('formations._form', ['bouton' => 'Mettre à jour'])
        </form>
    </div>
</div>
@endsection