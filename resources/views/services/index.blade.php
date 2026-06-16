@extends('layouts.app')

@section('content')

<div class="container mt-5">

    {{-- HEADER --}}
    <div class="text-center mb-5">

        <h1 class="fw-bold">
            Nos Services Médicaux
        </h1>

        <p class="text-muted">
            L’hôpital met à votre disposition plusieurs services spécialisés pour votre santé et votre bien-être.
        </p>

    </div>

    {{-- SERVICES --}}
    <div class="row g-4">

        {{-- URGENCES --}}
        <div class="col-md-4">

            <div class="card h-100 shadow border-0">

                <div class="card-body text-center">

                    <h4 class="text-danger">
                        🚑 Urgences
                    </h4>

                    <p>
                        Prise en charge rapide des cas critiques 24h/24 et 7j/7.
                    </p>

                </div>

            </div>

        </div>

        {{-- CONSULTATION --}}
        <div class="col-md-4">

            <div class="card h-100 shadow border-0">

                <div class="card-body text-center">

                    <h4 class="text-primary">
                        🩺 Consultations
                    </h4>

                    <p>
                        Consultations générales et spécialisées avec nos médecins qualifiés.
                    </p>

                </div>

            </div>

        </div>

        {{-- LABORATOIRE --}}
        <div class="col-md-4">

            <div class="card h-100 shadow border-0">

                <div class="card-body text-center">

                    <h4 class="text-success">
                        🧪 Laboratoire
                    </h4>

                    <p>
                        Analyses médicales précises et rapides pour un diagnostic fiable.
                    </p>

                </div>

            </div>

        </div>

        {{-- IMAGERIE --}}
        <div class="col-md-4">

            <div class="card h-100 shadow border-0">

                <div class="card-body text-center">

                    <h4 class="text-warning">
                        🩻 Imagerie Médicale
                    </h4>

                    <p>
                        Radiographie, échographie et scanners modernes.
                    </p>

                </div>

            </div>

        </div>

        {{-- MATERNITE --}}
        <div class="col-md-4">

            <div class="card h-100 shadow border-0">

                <div class="card-body text-center">

                    <h4 class="text-pink">
                        👶 Maternité
                    </h4>

                    <p>
                        Suivi de grossesse et accouchement sécurisé avec soins spécialisés.
                    </p>

                </div>

            </div>

        </div>

        {{-- PHARMACIE --}}
        <div class="col-md-4">

            <div class="card h-100 shadow border-0">

                <div class="card-body text-center">

                    <h4 class="text-info">
                        💊 Pharmacie
                    </h4>

                    <p>
                        Distribution de médicaments et conseils pharmaceutiques.
                    </p>

                </div>

            </div>

        </div>

    </div>

    {{-- CTA --}}
    <div class="text-center mt-5">

        <a href="/rendezvous/create" class="btn btn-primary btn-lg">

            Prendre un rendez-vous

        </a>

    </div>

</div>

@endsection