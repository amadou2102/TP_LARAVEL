@extends('layouts.app')

@section('content')
    <h2>Créer une nouvelle Filière</h2>

    @if ($errors->any())
        <div class="alert alert-error">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('filieres.store') }}" method="POST">
        @csrf <div>
            <label for="nom">Nom de la Filière:</label>
            <input type="text" id="nom" name="nom" value="{{ old('nom') }}" required>
        </div>
        
        <button type="submit" style="margin-top: 15px;">Enregistrer</button>
        <a href="{{ route('filieres.index') }}" style="margin-left: 10px;">Annuler et retourner</a>
    </form>
@endsection