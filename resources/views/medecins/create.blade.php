@extends('layouts.app')

@section('content')

<div class="container mt-5">

    <div class="card shadow">

        <div class="card-header bg-primary text-white">
            <h3>Ajouter un Médecin</h3>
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

            <form method="POST" action="/medecins">
                @csrf

                {{-- NOM --}}
                <div class="mb-3">
                    <label>Nom</label>
                    <input type="text" name="nom" class="form-control" required>
                </div>

                {{-- PRENOM --}}
                <div class="mb-3">
                    <label>Prénom</label>
                    <input type="text" name="prenom" class="form-control" required>
                </div>

                {{-- SPECIALITE --}}
                <div class="mb-3">
                    <select name="specialite_id" class="form-control">
                         @foreach($specialites as $specialite)
                              <option value="{{ $specialite->id }}">
                                    {{ $specialite->nom }}
                              </option>
                         @endforeach
                    </select>
                   </div>
                 {{-- EMAIL --}}
                <div class="mb-3">
                     <label class="form-label">Email</label>
                     <input type="email" name="email" class="form-control" placeholder="Votre email"required>
                </div>
                

                <button type="submit" class="btn btn-success">
                     Enregistrer
                </button>

                <a href="/medecins" class="btn btn-secondary">
                    Retour
                </a>

            </form>

        </div>

    </div>

</div>

@endsection