@extends('layouts.app')

@section('content')

<div class="container mt-5">

    <div class="card shadow">

        <div class="card-header bg-primary text-white">
            <h3>Ajouter une Spécialité</h3>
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

            <form method="POST" action="/specialites">

                @csrf

                {{-- NOM DE LA SPECIALITE --}}
                <div class="mb-3">

                    <label class="form-label">
                        Nom de la spécialité
                    </label>

                    <input
                        type="text"
                        name="nom"
                        class="form-control"
                        placeholder="Ex : Cardiologie"
                        required
                    >

                </div>


                <button
                    type="submit"
                    class="btn btn-success"
                >
                    Enregistrer
                </button>

                <a
                    href="/specialites"
                    class="btn btn-secondary"
                >
                    Retour
                </a>

            </form>

        </div>

    </div>

</div>

@endsection