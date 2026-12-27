@extends('layouts.paziente')

@section('title', 'Messaggi')

@section('content')
<div class="static">
    <ul class="breadcrumb">
        <li><a href="{{ route('paziente') }}">Home paziente</a></li>
        <li>Messaggi</li>
    </ul>
    <h1>Paziente - Messaggi</h1>
    <div class="container-messaggi">
        <a href="{{ route('paz_messaggiRicevuti') }}" class="bottoneMessaggi"><i class="fa-solid fa-inbox"></i> Messaggi Ricevuti</a>
        <a href="{{ route('paz_messaggiInviati') }}" class="bottoneMessaggi"><i class="fa-solid fa-paper-plane"></i> Messaggi Inviati</a>
        <a href="{{ route('paz_nuovoMessaggio') }}" class="bottoneMessaggi"><i class="fa-solid fa-pencil"></i> Invia Messaggio</a> 
    </div>
</div>
@endsection