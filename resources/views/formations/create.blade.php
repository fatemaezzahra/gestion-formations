@extends('layouts.app')

@section('title', 'Ajouter une formation')

@section('content')
<div class="card shadow">
    <div class="card-header bg-primary text-white">
        <h4>Ajouter une nouvelle formation</h4>
    </div>

    <div class="card-body">
        <form action="{{ route('formations.store') }}" method="POST">
            @csrf

            @include('formations._form', ['bouton' => 'Enregistrer'])
        </form>
    </div>
</div>
@endsection