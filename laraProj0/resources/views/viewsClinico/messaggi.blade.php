@extends('layouts.clinico')

@section('title', 'Messaggi')

@section('content')
<div class="static">
    <ul class="breadcrumb">
        <li><a href="{{ route('clinico') }}">Home clinico</a></li>
        <li>Messaggi</li>
    </ul>
    <h1>Clinico - Messaggi</h1>
    <div class="container-messaggi">
        <a href="{{ route('clin_messaggiRicevuti') }}" class="bottoneMessaggi"><i class="fa-solid fa-inbox"></i> Messaggi Ricevuti</a>
        <a href="{{ route('clin_messaggiInviati') }}" class="bottoneMessaggi"><i class="fa-solid fa-paper-plane"></i> Messaggi Inviati</a>
        <a href="{{ route('clin_nuovoMessaggio') }}" class="bottoneMessaggi"><i class="fa-solid fa-pencil"></i> Invia Messaggio</a> 
    </div>
</div>
@endsection