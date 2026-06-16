@extends('layouts.app')

@section('content')

<div class="container mt-5">

    {{-- HERO SECTION --}}
    <div class="text-center p-5 bg-primary text-white rounded shadow navbar navbar-dark bg-dark">

        <h1 class="display-4 fw-bold">
            MediRendezVous
        </h1>

        <p class="lead mt-3">
            Système intelligent de gestion et d’analyse des rendez-vous médicaux
        </p>

        <p>
            Simplifiez la prise de rendez-vous entre patients et médecins, avec un suivi automatisé et efficace.
        </p>

        

    </div>

    {{-- SERVICES RAPIDES --}}
    <div class="row mt-5 text-center g-4">

        <div class="col-md-4">

            <div class="card shadow border-0 h-100">

                <div class="card-body">

                    <h4>🩺 Gestion des patients</h4>

                    <p>
                        Suivi complet des dossiers patients et historique médical.
                    </p>

                </div>

            </div>

        </div>

        <div class="col-md-4">

            <div class="card shadow border-0 h-100">

                <div class="card-body">

                    <h4>📅 Rendez-vous intelligents</h4>

                    <p>
                        Attribution automatique des médecins selon le motif.
                    </p>

                </div>

            </div>

        </div>

        <div class="col-md-4">

            <div class="card shadow border-0 h-100">

                <div class="card-body">

                    <h4>📊 Analyse & statistiques</h4>

                    <p>
                        Tableaux de bord pour suivre l’activité de l’hôpital.
                    </p>

                </div>

            </div>

        </div>

    </div>

   
    </div>

</div>

@endsection