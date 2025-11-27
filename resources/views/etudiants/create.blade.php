@extends('layouts.app')

@section('content')
    <h2 class="mb-5 ">Inscrire un nouvel Étudiant</h2>

    @if ($errors->any())
        <div class="alert alert-error">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('etudiants.store') }}" method="POST" class="form-group mb-5">
        @csrf
        <legend>Entrer les informations de l'étudiant</legend>
        
        <div class="mb-3">
            <label for="nom">Nom :</label>
            <input type="text" id="nom" name="nom" value="{{ old('nom') }}" required>
        </div>

        <div class="mb-3">
            <label for="email">Email :</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" required>
        </div>

        <div class="mb-3">
            <label for="date_naissance">Date de Naissance :</label>
            <input type="date" id="date_naissance" name="date_naissance" value="{{ old('date_naissance') }}">
        </div>

        <div class="mb-3">
            <label for="filiere_id">Filière :</label>
            <select name="filiere_id" id="filiere_id" required>
                <option value="">-- Choisir une filière --</option>
                @foreach ($filieres as $filiere)
                    <option value="{{ $filiere->id }}" {{ old('filiere_id') == $filiere->id ? 'selected' : '' }}>
                        {{ $filiere->nom }}
                    </option>
                @endforeach
            </select>  
        </div>
        
        <button type="submit" class="btn btn-primary">Inscrire l'Étudiant</button>
        <a href="{{ route('etudiants.index') }}" class="btn btn-secondary">Retour à la liste</a>
    </form>
@endsection