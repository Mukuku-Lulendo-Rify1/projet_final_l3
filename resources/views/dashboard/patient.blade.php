@extends('layouts.app')

@section('content')

<div class="container mt-5">

    {{-- HEADER --}}
    <div   class="bg-primary text-white p-4 card-header bg-dark text-white">
        <h1 class="mb-2">
            Dashboard Patient
        </h1>

        <p class="mb-0">
            Bienvenue
            <strong>{{ session('user_name') }}</strong>
        </p>
    </div>

    {{-- STATISTIQUES --}}
    <div class="row mb-4 justify-content-center">

        <div class="col-md-4 col-lg-22 mb-4 ">
            <div class="card shadow border-0">
                <div class="card-body text-center">

                    <h5 class="card-title">
                        Rendez-vous
                    </h5>

                    <h2 class="text-primary">
                        {{ count($rendezvous ?? []) }}
                    </h2>

                </div>
            </div>
        </div>
        <div class="col-md-4 col-lg-22 mb-3">
            <div class="card shadow border-0">
                <div class="card-body text-center">

                    <h5 class="card-title">
                        Médecins
                    </h5>

                    <h2 class="text-danger">
                        {{ count($medecins ?? []) }}
                    </h2>

                </div>
            </div>
        </div>

    </div>

    {{-- ACTIONS RAPIDES --}}
    <div class="card shadow border-0 mb-4">

        <div class="card-header bg-dark text-white">
            Actions Rapides
        </div>

        <div class="card-body">

            <a href="/rendezvous"
               class="btn btn-primary me-2 mb-2">
                Mes Rendez-vous
            </a>

            <a href="/rendezvous/create"
               class="btn btn-warning text-dark mb-2">
                Prendre Rendez-vous
            </a>

        </div>
    </div>

    {{-- TABLEAU DES RDV --}}
    <div class="card shadow border-0">

        <div class="bg-primary text-white p-4 card-header bg-dark text-white">
            Mes Derniers Rendez-vous
        </div>

        <div class="card-body">

            <table class="table table-bordered table-hover">

                <thead class="table-dark">

                    <tr>
                        <th>Date</th>
                        <th>Heure</th>
                        <th>Médecin</th>
                        <th>Statut</th>
                    </tr>

                </thead>

                <tbody>

                    @forelse($rendezvous as $rdv)

                        <tr>

                            <td>
                                {{ $rdv->date_rdv }}
                            </td>

                            <td>
                                {{ $rdv->heure_rdv }}
                            </td>

                            <td>
                                Dr.
                                {{ $rdv->medecin_nom }}
                                {{ $rdv->medecin_prenom }}
                            </td>
                            <td>

                               @if($rdv->statut == 'En attente')
                               <span class="badge bg-warning text-dark">
                                 En attente
                                </span>

                               @elseif($rdv->statut == 'Confirmé')
                                <span class="badge bg-success">
                                    Confirmé
                                </span>
                               @elseif($rdv->statut == 'Annulé')
                               <span class="badge bg-danger">
                                Annulé
                            </span>
                            @else
                               <span class="badge bg-secondary">
                                  {{ $rdv->statut }}
                               </span>
                             @endif

</td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="4" class="text-center">
                                Aucun rendez-vous trouvé
                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection



