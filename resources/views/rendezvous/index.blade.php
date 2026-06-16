@extends('layouts.app')

@section('content')

<h2>Rendez-vous</h2>

<a href="/rendezvous/create" class="btn btn-primary mb-2">Ajouter</a>
 <a href="/logout" class="text-danger">Logout</a>

<table class="table table-bordered">

    <thead>

        <tr>

            <th>Patient</th>
            <th>Médecin</th>
            <th>Date</th>
             <th>Motif</th>
            <th>Statut</th>
            <th>Actions</th>

        </tr>

    </thead>

    <tbody>

        @foreach($rendezvous as $rdv)

        <tr>

            <td>{{ $rdv->patient }}</td>

            <td>{{ $rdv->medecin }}</td>

            <td>{{ $rdv->date_rdv }}</td>
               <td>{{ $rdv->motif }}</td>

            <td>

                @if($rdv->statut == 'En attente')

                    <span class="badge bg-warning">

                        En attente

                    </span>

                @elseif($rdv->statut == 'Confirmé')

                    <span class="badge bg-success">

                        Confirmé

                    </span>

                @else

                    <span class="badge bg-danger">

                        Annulé

                    </span>

                @endif

            </td>
            @if(session('role') == 'admin')
            <td>

                <a href="/rendezvous/confirmer/{{ $rdv->id }}"
                   class="btn btn-success btn-sm">

                    Confirmer

                </a>

                <a href="/rendezvous/annuler/{{ $rdv->id }}"
                   class="btn btn-danger btn-sm">

                    Annuler

                </a>

            </td>
            @endif
        </tr>

        @endforeach

    </tbody>

</table>

@endsection