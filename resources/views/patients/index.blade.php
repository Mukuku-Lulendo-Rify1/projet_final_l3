@extends('layouts.app')

@section('content')

<h2>Patients</h2>

<a href="/patients/create" class="btn btn-primary mb-2">Ajouter</a>

<table class="table table-bordered">
    <tr>
        <th>Nom</th>
        <th>Prénom</th>
        <th>Téléphone</th>
        <th>Email</th>
        <th>Actions</th>
    </tr>

    @foreach($patients as $patient)
    <tr>
        <td>{{ $patient->nom }}</td>
        <td>{{ $patient->prenom }}</td>
        <td>{{ $patient->telephone }}</td>
        <td>{{ $patient->email }}</td>
        <td>
            <a href="/patients/{{ $patient->id }}/edit" class="btn btn-warning btn-sm">Edit</a>
            <a href="/patients/delete/{{ $patient->id }}" class="btn btn-danger btn-sm">Delete</a>
        </td>
    </tr>
    @endforeach

</table>

@endsection