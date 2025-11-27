@extends('layouts.app')

@section('content')
    <h2 class="mb-5">Créer une nouvelle Filière</h2>

    @if ($errors->any())
        <div class="alert alert-error">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('filieres.store') }}" method="POST" class="form-group mb-5">
        <legend>Entrer le nom de la filiere</legend>
        @csrf <div class="mb-3">
            <label for="nom">Nom de la Filière:</label>
            <input type="text" id="nom" name="nom" value="{{ old('nom') }}" required>
        </div>
        
        <button class="btn btn-primary" type="submit">Enregistrer</button>
        <a href="{{ route('filieres.index') }}" class="btn btn-secondary" style="margin-left: 10px;">Annuler et retourner</a>
    </form>
@endsection