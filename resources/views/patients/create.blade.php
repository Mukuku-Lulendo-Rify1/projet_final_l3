@extends('layouts.app')

@section('content')

<h2>Ajouter Patient</h2>

<form method="POST" action="/patients">
    @csrf

    <input type="text" name="nom" class="form-control mb-2" placeholder="Nom">
    <input type="text" name="prenom" class="form-control mb-2" placeholder="Prénom">
    <input type="text" name="telephone" class="form-control mb-2" placeholder="Téléphone">
    <input type="email" name="email" class="form-control mb-2" placeholder="Email">

    <button class="btn btn-success">Enregistrer</button>
</form>

@endsection