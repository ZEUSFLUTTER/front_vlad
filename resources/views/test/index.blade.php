@extends('layouts.app')

@section('content')
    <div class="container mt-5">
        <div class="card">
            <div class="card-header">
                <h2>Test de la Connexion API</h2>
            </div>
            <div class="card-body">
                @if(isset($result) && $result['message'] == 'Connection OK')
                    <div class="alert alert-success">
                        <p>✅ Connexion à la base de données réussie!</p>
                        <p>Message de l'API: **{{ $result['message'] }}**</p>
                    </div>
                @else
                    <div class="alert alert-danger">
                        <p>❌ Échec de la connexion à la base de données.</p>
                        <p>Message de l'API: **{{ $result['message'] ?? 'Aucune réponse ou erreur de l\'API.' }}**</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection