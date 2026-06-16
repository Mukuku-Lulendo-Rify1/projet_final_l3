@extends('layouts.app')

@section('content')

<div class="container-fluid mt-4">

    {{-- HEADER --}}
    <div class="row mb-4">

        <div class="col-12">

            <div class="bg-dark text-white p-5 rounded shadow">

                <div class="d-flex justify-content-between align-items-center flex-wrap">

                    <div>

                        <h1 class="fw-bold">
                            Dashboard Administrateur
                        </h1>

                        <p class="mb-0 fs-5">

                            Bienvenue
                            <strong>{{ session('user_name') }}</strong>

                        </p>

                    </div>

                    <div class="mt-3 mt-md-0">

                        <a href="/services"
                           class="btn btn-outline-light">

                            Voir les Services

                        </a>

                    </div>

                </div>

            </div>

        </div>

    </div>

    {{-- STATISTIQUES --}}
    <div class="row g-4 mb-5">

        {{-- PATIENTS --}}
        <div class="col-lg-4 col-md-6">

            <div class="card border-0 shadow-lg h-100">

                <div class="card-body text-center">

                    <div class="mb-3 fs-1">
                        👨‍⚕️
                    </div>

                    <h5 class="text-muted">
                        Patients
                    </h5>

                    <h1 class="display-4 fw-bold text-primary">

                        {{ $patients }}

                    </h1>

                    <p class="text-muted">
                        Nombre total de patients enregistrés
                    </p>

                </div>

            </div>

        </div>

        {{-- MEDECINS --}}
        <div class="col-lg-4 col-md-6">

            <div class="card border-0 shadow-lg h-100">

                <div class="card-body text-center">

                    <div class="mb-3 fs-1">
                        🩺
                    </div>

                    <h5 class="text-muted">
                        Médecins
                    </h5>

                    <h1 class="display-4 fw-bold text-success">

                        {{ $medecins }}

                    </h1>

                    <p class="text-muted">
                        Médecins actifs dans le système
                    </p>

                </div>

            </div>

        </div>

        {{-- RENDEZ-VOUS --}}
        <div class="col-lg-4 col-md-12">

            <div class="card border-0 shadow-lg h-100">

                <div class="card-body text-center">

                    <div class="mb-3 fs-1">
                        📅
                    </div>

                    <h5 class="text-muted">
                        Rendez-vous
                    </h5>

                    <h1 class="display-4 fw-bold text-warning">

                        {{ $rendezvous }}

                    </h1>

                    <p class="text-muted">
                        Rendez-vous programmés
                    </p>

                </div>

            </div>

        </div>

    </div>

    {{-- ACTIONS RAPIDES --}}
    <div class="card border-0 shadow-lg mb-5">

        <div class="card-header bg-primary text-white">

            <h4 class="mb-0">
                ⚡ Actions Rapides
            </h4>

        </div>

        <div class="card-body">

            <div class="row g-3">

                <div class="col-md-3">

                    <a href="/patients"
                       class="btn btn-outline-primary w-100 p-3">

                        👨‍⚕️ Patients

                    </a>

                </div>

                <div class="col-md-3">

                    <a href="/medecins"
                       class="btn btn-outline-success w-100 p-3">

                        🩺 Médecins

                    </a>

                </div>

                <div class="col-md-3">

                    <a href="/rendezvous"
                       class="btn btn-outline-warning w-100 p-3">

                        📅 Rendez-vous

                    </a>

                </div>

                <div class="col-md-3">

                    <a href="/specialites"
                       class="btn btn-outline-dark w-100 p-3">

                        🏥 Spécialités

                    </a>

                </div>

            </div>

        </div>

    </div>

    {{-- GRAPHIQUE --}}
    <div class="card border-0 shadow-lg mb-5">

        <div class="card-header bg-success text-white">

            <h4 class="mb-0">
                📊 Analyse du système
            </h4>

        </div>

        <div class="card-body">

            <canvas id="dashboardChart"
                    height="100"></canvas>

        </div>

    </div>

    {{-- TABLEAU --}}
    <div class="card border-0 shadow-lg">

        <div class="card-header bg-dark text-white">

            <h4 class="mb-0">
                📋 Résumé Général
            </h4>

        </div>

        <div class="card-body">

            <table class="table table-hover table-bordered align-middle">

                <thead class="table-light">

                    <tr>

                        <th>Élément</th>

                        <th>Total</th>

                        <th>Description</th>

                    </tr>

                </thead>

                <tbody>

                    <tr>

                        <td>
                            Patients
                        </td>

                        <td>
                            {{ $patients }}
                        </td>

                        <td>
                            Nombre total de patients enregistrés
                        </td>

                    </tr>

                    <tr>

                        <td>
                            Médecins
                        </td>

                        <td>
                            {{ $medecins }}
                        </td>

                        <td>
                            Personnel médical disponible
                        </td>

                    </tr>

                    <tr>

                        <td>
                            Rendez-vous
                        </td>

                        <td>
                            {{ $rendezvous }}
                        </td>

                        <td>
                            Rendez-vous programmés dans le système
                        </td>

                    </tr>

                </tbody>

            </table>

        </div>

    </div>

</div>

{{-- CHART JS --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>

const ctx = document.getElementById('dashboardChart');

new Chart(ctx, {

    type: 'bar',

    data: {

        labels: [

            'Patients',
            'Médecins',
            'Rendez-vous'

        ],

        datasets: [{

            label: 'Statistiques du système',

            data: [

                {{ $patients }},
                {{ $medecins }},
                {{ $rendezvous }}

            ],

            borderWidth: 1

        }]

    },

    options: {

        responsive: true,

        plugins: {

            legend: {

                display: true

            }

        },

        scales: {

            y: {

                beginAtZero: true

            }

        }

    }

});

</script>

@endsection