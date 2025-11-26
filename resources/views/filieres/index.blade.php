@extends('layouts.app')

@section('content')
    <h2>Liste des Filières</h2>
    
    <a href="{{ route('filieres.create') }}" style="float: right; margin-bottom: 20px; padding: 8px 15px; background-color: green; color: white; text-decoration: none; border-radius: 4px;">
        Ajouter une Filière
    </a>

    @if ($filieres->isEmpty())
        <p>Aucune filière n'a été trouvée.</p>
    @else
        <table border="1" width="100%" cellpadding="10" style="border-collapse: collapse;">
            <thead>
                <tr style="background-color: #f2f2f2;">
                    <th>ID</th>
                    <th>Nom</th>
                    <th>Date de Création</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($filieres as $filiere)
                    <tr>
                        <td>{{ $filiere->id }}</td>
                        <td>{{ $filiere->nom }}</td>
                        <td>{{ $filiere->created_at->format('d/m/Y H:i') }}</td>
                        <td>
                            <form action="{{ route('filieres.destroy', $filiere->id) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" 
                                        onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette filière ? (Interdit si étudiants)')"
                                        style="background-color: red; color: white; border: none; padding: 5px 10px; cursor: pointer;">
                                    Supprimer
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
@endsection