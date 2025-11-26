@extends('layouts.app')

@section('content')
    <h2>Inscrire un nouvel Étudiant</h2>

    @if ($errors->any())
        <div class="alert alert-error">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('etudiants.store') }}" method="POST">
        @csrf
        
        <div>
            <label for="nom">Nom :</label>
            <input type="text" id="nom" name="nom" value="{{ old('nom') }}" required>
        </div>

        <div>
            <label for="email">Email :</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" required>
        </div>

        <div>
            <label for="date_naissance">Date de Naissance :</label>
            <input type="date" id="date_naissance" name="date_naissance" value="{{ old('date_naissance') }}">
        </div>

        <div>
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
        
        <button type="submit">Inscrire l'Étudiant</button>
        <a href="{{ route('etudiants.index') }}">Retour à la liste</a>
    </form>
@endsection