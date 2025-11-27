@extends('layouts.app')

@section('content')
    <h2 class="mb-5">Liste des Étudiants</h2>
    <a href="{{ route('etudiants.create') }}" class="btn btn-primary mb-3" style="float: right;">
        Inscrire un Nouvel Étudiant
    </a>

    @if ($etudiants->isEmpty())
        <p>Aucun étudiant n'a été trouvé.</p>
    @else
        <table class="table table-bordered">
            <thead>
                <tr style="background-color: #f2f2f2;">
                    <th>ID</th>
                    <th>Nom</th>
                    <th>Email</th>
                    <th>Date de Naissance</th>
                    <th>Filière</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($etudiants as $etudiant)
                    <tr>
                        <td>{{ $etudiant->id }}</td>
                        <td>{{ $etudiant->nom }}</td>
                        <td>{{ $etudiant->email }}</td>
                        <td>{{ $etudiant->date_naissance ?? 'N/A' }}</td>
                        <td>{{ $etudiant->filiere->nom }}</td> <td>
                            <form action="{{ route('etudiants.destroy', $etudiant->id) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" onclick="return confirm('Êtes-vous sûr de vouloir supprimer cet étudiant ?')">Supprimer</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
@endsection