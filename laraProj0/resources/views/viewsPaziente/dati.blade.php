@extends('layouts.paziente')

@section('title', 'I tuoi dati')

@section('content')
<div class="static">
    <ul class="breadcrumb">
        <li><a href="{{ route('paziente') }}">Home paziente</a></li>
        <li>I tuoi dati</li>
    </ul>
    <h1>Paziente - I tuoi dati</h1>
    <div class="static-user-container">
        <div class="view-data">
            @isset($paziente)
            <div class="info">
                <p class="patient-data-label" id="name"><b>Nome:</b> {{ $paziente->name }}</p>
                <p class="patient-data-label" id="surname"><b>Cognome:</b> {{ $paziente->surname }}</p>
                <p class="patient-data-label" id="data_nascita"><b>Data di nascita:</b> {{ $paziente->data_di_nascita }}</p>
                <p class="patient-data-label" id="genere"><b>Genere:</b> {{ $paziente->genere }}</p>
                <p class="patient-data-label" id="indirizzo"><b>Indirizzo:</b> {{ $paziente->indirizzo }}</p>
                <p class="patient-data-label" id="telefono"><b>Telefono:</b> {{ $paziente->telefono }}</p>
                <p class="patient-data-label" id="email"><b>Email:</b> {{ $paziente->email }}</p>
                <p class="patient-data-label" id="username"><b>Username:</b> {{ $paziente->username }}</p>
            </div>
            @endisset()
        </div>
        <form action="{{ route('paz_modificaDati') }}" method="get">
            <button type="submit" class="modify-button">Modifica</button>
        </form> 
    </div>
</div>
@endsection