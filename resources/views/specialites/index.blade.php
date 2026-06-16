@extends('layouts.app')

@section('content')

<h2>Spécialités</h2>

<a href="/specialites/create" class="btn btn-primary mb-2">Ajouter</a>

<table class="table table-bordered">
@foreach($specialites as $s)
<tr>
    <td>{{ $s->nom }}</td>
</tr>
@endforeach
</table>

@endsection