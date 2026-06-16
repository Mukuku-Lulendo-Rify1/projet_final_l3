@extends('layouts.app')

@section('content')

<div class="container-fluid mt-4">

    {{-- HEADER --}}
    <div class="row mb-4">

        <div class="col-12">

            <div class="bg-success text-white p-5 rounded shadow">

                <div class="d-flex justify-content-between align-items-center flex-wrap">

                    <div>

                        <h1 class="fw-bold">
                            Dashboard Médecin
                        </h1>

                        <p class="mb-0 fs-5">

                            Bienvenue
                            <strong>{{ session('user_name') }}</strong>

                        </p>

                    </div>

                    <div class="mt-3 mt-md-0">

                        <a href="/rendezvous"
                           class="btn btn-outline-light">

                            Voir les Rendez-vous

                        </a>

                    </div>

                </div>

            </div>

        </div>

    </div>

    {{-- STATISTIQUES --}}
    <div class="row g-4 mb-5 justify-content-center">

        {{-- RENDEZ-VOUS --}}
        <div class="col-lg-4 col-md-5">

            <div class="card border-0 shadow-lg h-100">

                <div class="card-body text-center">

                    <div class="fs-1 mb-3">
                        📅
                    </div>

                    <h5 class="text-muted">
                        Rendez-vous
                    </h5>

                    <h1 class="display-4 fw-bold text-primary">

                        {{ count($rendezvous ?? []) }}

                    </h1>

                    <p class="text-muted">
                        Rendez-vous assignés
                    </p>

                </div>

            </div>

        </div>

        {{-- EN ATTENTE --}}
        <div class="col-lg-4 col-md-6">

            <div class="card border-0 shadow-lg h-100">

                <div class="card-body text-center">

                    <div class="fs-1 mb-3">
                        ⏳
                    </div>

                    <h5 class="text-muted">
                        En attente
                    </h5>

                    <h1 class="display-4 fw-bold text-warning">

                        {{ $en_attente ?? 0 }}

                    </h1>

                    <p class="text-muted">
                        Rendez-vous non traités
                    </p>

                </div>

            </div>

        </div>

        

                 


    </div>

  

    {{-- GRAPHIQUE --}}
    <div class="card border-0 shadow-lg mb-5">

        <div class="card-header bg-primary text-white">

            <h4 class="mb-0">
                📊 Activité du Médecin
            </h4>

        </div>

        <div class="card-body">

            <canvas id="medecinChart"
                    height="100"></canvas>

        </div>

    </div>

    

</div>

{{-- CHART JS --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>

const ctx = document.getElementById('medecinChart');

new Chart(ctx, {

    type: 'doughnut',

    data: {

        labels: [

            'En attente',
            'Terminés'

        ],

        datasets: [{

            label: 'Rendez-vous',

            data: [

                {{ $en_attente ?? 0 }},
                {{ $termines ?? 0 }}

            ],

            borderWidth: 1

        }]

    },

    options: {

        responsive: true

    }

});

</script>

@endsection