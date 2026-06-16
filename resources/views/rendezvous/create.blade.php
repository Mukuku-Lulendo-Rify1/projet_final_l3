@extends('layouts.app')

@section('content')

<div class="container mt-5">

    <div class="card shadow">

        <div class="card-header bg-primary text-white">
            <h3>Prendre un Rendez-vous</h3>
        </div>

        <div class="card-body">

            @if ($errors->any())

                <div class="alert alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>

            @endif

            <form method="POST" action="/rendezvous/store">

                @csrf

                <div class="mb-3">
                    <label>Nom</label>
                    <input
                        type="text"
                        name="nom"
                        class="form-control"
                        required
                    >
                </div>

                <div class="mb-3">
                    <label>Prénom</label>
                    <input
                        type="text"
                        name="prenom"
                        class="form-control"
                        required
                    >
                </div>

                <div class="mb-3">
                    <label>Téléphone</label>
                    <input
                        type="text"
                        name="telephone"
                        class="form-control"
                        required
                    >
                </div>

                <div class="mb-3">
                    <label>Email</label>
                    <input
                        type="email"
                        name="email"
                        class="form-control"
                    >
                </div>

                <div class="mb-3">
                    <label>Motif de consultation</label>
                    <textarea
                        name="motif"
                        rows="5"
                        class="form-control"
                        placeholder="Décrivez votre problème..."
                        required
                    ></textarea>
                </div>

                <button
                    type="submit"
                    class="btn btn-success">
                    Envoyer la demande
                </button>

                <a
                    href="/dashboard/patient"
                    class="btn btn-secondary">
                    Retour
                </a>

            </form>

        </div>

    </div>

</div>

@endsection