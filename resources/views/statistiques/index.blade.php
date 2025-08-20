@extends('layouts.app')

@section('content')
    <div class="container">
        <h1>Tableau de bord des statistiques</h1>
        
        <a href="{{ route('statistiques.export') }}" class="btn btn-secondary mb-3">
            Exporter en PDF
        </a>

        @if (session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <div class="row">
            <div class="col-md-6">
                <div class="card mb-4">
                    <div class="card-header">Jours de congé par utilisateur</div>
                    <div class="card-body">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Nom</th>
                                    <th>Total Jours</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($joursParUser as $user)
                                    <tr>
                                        <td>{{ $user['nom'] }}</td>
                                        <td>{{ $user['totalJours'] }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card mb-4">
                    <div class="card-header">Congés validés par mois (Année en cours)</div>
                    <div class="card-body">
                        <canvas id="congesParMoisChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">Jours d'absence les plus fréquents</div>
            <div class="card-body">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Date de début</th>
                            <th>Nombre d'absences</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($picAbsences as $pic)
                            <tr>
                                <td>{{ \Carbon\Carbon::parse($pic['dateDebut'])->format('d/m/Y') }}</td>
                                <td>{{ $pic['nombreAbsences'] }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

    </div>

    {{-- Script to render the chart --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const ctx = document.getElementById('congesParMoisChart').getContext('2d');
        const congesParMois = @json($congesParMois);
        const labels = congesParMois.map(item => new Date(item.mois).toLocaleString('fr-FR', { month: 'long' }));
        const data = congesParMois.map(item => item.nombreConges);

        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Nombre de congés validés',
                    data: data,
                    backgroundColor: 'rgba(54, 162, 235, 0.5)',
                    borderColor: 'rgba(54, 162, 235, 1)',
                    borderWidth: 1
                }]
            },
            options: {
                scales: {
                    y: {
                        beginAtZero: true,
                        title: {
                            display: true,
                            text: 'Nombre de congés'
                        }
                    }
                }
            }
        });
    </script>
@endsection