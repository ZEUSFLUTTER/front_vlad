@extends('layouts.app')

@section('content')
    <div class="container">
        <h1>Gestion des utilisateurs</h1>
        <a href="{{ route('utilisateurs.create') }}" class="btn btn-primary mb-3">
            Ajouter un nouvel utilisateur
        </a>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nom</th>
                    <th>Email</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($utilisateurs as $utilisateur)
                    <tr>
                        <td>{{ $utilisateur['id'] }}</td>
                        <td>{{ $utilisateur['nom'] }}</td>
                        <td>{{ $utilisateur['email'] }}</td>
                        <td>
                            <a href="{{ route('utilisateurs.edit', $utilisateur['id']) }}" class="btn btn-warning btn-sm">Modifier</a>
                            <form action="{{ route('utilisateurs.destroy', $utilisateur['id']) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Êtes-vous sûr de vouloir supprimer cet utilisateur?')">Supprimer</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection