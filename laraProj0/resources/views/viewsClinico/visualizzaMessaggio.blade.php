@extends('layouts.clinico')

@section('title', 'Messaggi')

@section('content')
<div class="static">
    <ul class="breadcrumb">
        <li><a href="{{ route('clinico') }}">Home clinico</a></li>
        <li><a href="{{ route('clin_messaggi') }}">Messaggi</a></li>
        <li><a href="{{ route('clin_messaggiRicevuti') }}">Messaggi ricevuti</a></li>
        <li>Visualizza messaggi</li>
    </ul>
    <h1>Clinico - Visualizza Messaggio</h1>
    
    <div class="static-user-container">
        {{ html()->form('GET')->route('clin_rispondiMessaggio')->class(['view-messaggio'])->open() }}
        @csrf
        <div class="input-form">
            {{ html()->label('Oggetto: ', 'oggetto')->class(['label-input']) }}
            {{ html()->text('oggetto')->class(['text-input'])->value($messaggio->oggetto)->id('oggetto')->disabled() }}
        </div>
        <div class="input-form">
            {{ html()->label('Corpo del messaggio: ', 'corpo')->class(['label-input']) }}
            {{ html()->textarea('corpo')->class(['text-input'])->value($messaggio->corpo)->id('corpo')->disabled() }}
        </div>
        @if($canAnswer)
        {{ html()->hidden('cod_messaggio')->value($messaggio->cod_messaggio) }}
        <input type="submit" value="Rispondi" id="rispondi"></input>
        <input type="submit" value="Indietro" formaction="{{route('clin_messaggiRicevuti')}}" id="indietro"></input>
        @else
        <input type="submit" value="Indietro" formaction="{{route('clin_messaggiInviati')}}" id="indietro"></input>
        @endif
        {{ html()->form()->close() }}
    </div>
    {{ html()->form()->close() }}
</div>
@endsection