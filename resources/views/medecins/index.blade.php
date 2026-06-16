@extends('layouts.app')

@section('content')

<h2>Médecins</h2>

<a href="/medecins/create" class="btn btn-primary mb-2">Ajouter</a>

<table class="table table-bordered">
<tr>
    <th>Nom</th>
    <th>Prénom</th>
    <th>Spécialité</th>
</tr>

@foreach($medecins as $m)
<tr>
    <td>{{ $m->nom }}</td>
    <td>{{ $m->prenom }}</td>
    <td>{{ $m->specialite }}</td>
</tr>
@endforeach
</table>

@endsection