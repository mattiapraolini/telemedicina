@extends('layouts.paziente')

@section('title', 'Messaggi')

@section('content')
<div class="static">
    <ul class="breadcrumb">
        <li><a href="{{ route('paziente') }}">Home paziente</a></li>
        <li><a href="{{ route('paz_messaggi') }}">Messaggi</a></li>
        <li>Risposta Messaggio</li>
    </ul>
    <h1>Paziente - Invia Messaggio Risposta</h1>
    <div class="static-user-container">
    {{ html()->form('POST')->route('paz_validateRispostaMessaggio')->class(['view-invio-messaggi'])->open() }}
    @csrf
    <div class="view-messaggi">
        <div class="input-form">
            {{ html()->label('Oggetto: ', 'oggetto')->class(['label-input']) }}
            {{ html()->text('oggetto')->class(['text-input'])->value("RE: ".$messaggio->oggetto)->id('oggetto')->disabled() }}
        </div>
        <div class="input-form">
            {{ html()->label('Corpo del messaggio: ', 'corpo')->class(['label-input']) }}
            {{ html()->textarea('corpo')->class(['text-input'])->id('corpo') }}
            @if ($errors->first('corpo'))
            <ul class="errors">
                @foreach ($errors->get('corpo') as $message)
                <li>{{ $message }}</li>
                @endforeach
            </ul>
            @endif
        </div>
        <div class="input-form">
            <input type="hidden" id="orario" name="orario">        
        </div>
    </div>
    {{ html()->hidden('cod_messaggio_originale')->value($messaggio->cod_messaggio)}}
    <input type="submit" id="invia_messaggio btn" value="Invia">
    <input type="reset" id="annulla" value="Svuota i campi">
    {{ html()->form()->close() }}
        {{ html()->form('GET')->route('paz_messaggi')->open() }}
        <input type="submit" value="Indietro"></input>
        {{ html()->form()->close() }}
</div>
@endsection