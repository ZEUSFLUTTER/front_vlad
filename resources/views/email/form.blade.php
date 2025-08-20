<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test d'Envoi d'Email</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <div class="card">
            <div class="card-header">
                <h2>Test d'Envoi d'Email</h2>
            </div>
            <div class="card-body">
                @if(session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif
                @if(session('error'))
                    <div class="alert alert-danger">
                        {{ session('error') }}
                    </div>
                @endif
                <p>Cliquez sur le bouton ci-dessous pour envoyer un email de test via l'API.</p>
                <form action="{{ route('email.send') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-primary">Envoyer l'Email de Test</button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>