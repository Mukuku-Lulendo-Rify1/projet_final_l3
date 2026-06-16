@extends('layouts.app')

@section('content')

<div class="container mt-5">

    <div class="card shadow">

        <div class="card-header bg-primary text-white">
            <h3>Modifier un Patient</h3>
        </div>

        <div class="card-body">

            <form method="POST" action="/patients/{{ $patient->id }}">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label>Nom</label>
                    <input
                        type="text"
                        name="nom"
                        class="form-control"
                        value="{{ $patient->nom }}"
                        required>
                </div>

                <div class="mb-3">
                    <label>Prénom</label>
                    <input
                        type="text"
                        name="prenom"
                        class="form-control"
                        value="{{ $patient->prenom }}"
                        required>
                </div>

                <div class="mb-3">
                    <label>Téléphone</label>
                    <input
                        type="text"
                        name="telephone"
                        class="form-control"
                        value="{{ $patient->telephone }}"
                        required>
                </div>

                <div class="mb-3">
                    <label>Email</label>
                    <input
                        type="email"
                        name="email"
                        class="form-control"
                        value="{{ $patient->email }}">
                </div>

                <button type="submit" class="btn btn-success">
                    Mettre à jour
                </button>

                <a href="/patients" class="btn btn-secondary">
                    Retour
                </a>

            </form>

        </div>

    </div>

</div>

@endsection