@extends('layouts.clinico')

@section('title', 'I tuoi dati')

@section('content')
<div class="static">
    <ul class="breadcrumb">
        <li><a href="{{ route('clinico') }}">Home clinico</a></li>
        <li>I tuoi dati</li>
    </ul>
    <h1>Clinico - I tuoi dati</h1>
    <div class="static-user-container">
        <div class = 'view-data'>
        @isset($clinico)
            <div class='info'>
                <p class='clinic-data-label' id='name'><b>Nome:</b> {{ $clinico->name }} </p>
                <p class='clinic-data-label' id='surname'><b>Cognome:</b> {{ $clinico->surname }} </p>
                <p class='clinic-data-label' id='data_nascita'><b>Data di nascita:</b> {{ $clinico->data_di_nascita }} </p>
                <p class='clinic-data-label' id='email'><b>Email:</b> {{ $clinico->email }} </p>
                <p class='clinic-data-label' id='username'><b>Username:</b> {{ $clinico->username }} </p>
            </div>
            @endisset()
        </div>
        <form action="{{ route('clin_modificaDati') }}" method="get">
            <button type="submit" class="modify-button">Modifica</button>
        </form> 
    </div>
</div>
@endsection