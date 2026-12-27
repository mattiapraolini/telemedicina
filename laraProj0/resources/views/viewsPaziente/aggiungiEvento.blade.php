@extends('layouts.paziente')

@section('title', 'Aggiungi Disturbo')

@section('content')
<div class="static">
    <ul class="breadcrumb">
        <li><a href="{{ route('paziente') }}">Home paziente</a></li>
        <li><a href="{{ route('paz_eventi') }}">Eventi Disturbo</a></li>
        <li>Aggiungi disturbo</li>
    </ul>
    <h1>Paziente - Aggiungi disturbo</h1>
    <div class="static-user-container">
    <div class="container-add-evento-disturbi">
        {{ html()->form('POST')->route('paz_validateNuovoEvento')->class(['modify-data-paziente-form'])->open() }}
        @csrf
        <div class="input-form">
            {{ html()->label("Seleziona l'evento dei disturbi elencati: ", 'nome')->class(['label-input']) }}
            {{ html()->select('nome')->class(['input'])->id('nome')->open() }}
            @foreach ($disturbi_paziente as $disturbo)
                {{ html()->option($disturbo->nome)->value($disturbo->cod_disturbo_motorio) }}
            @endforeach
            {{ html()->select()->close() }}
            @if ($errors->first('nome'))
            <ul class="errors">
                @foreach ($errors->get('nome') as $message)
                <li>{{ $message }}</li>
                @endforeach
            </ul>
            @endif
        </div>
        <div class="input-form">
            {{ html()->label("Inserisci l'orario dell'evento di disturbo: ", 'orario')->class(['label-input']) }}
            {{ html()->datetime('orario')->class(['text-input'])->id('orario') }}
            @if ($errors->first('orario'))
            <ul class="errors">
                @foreach ($errors->get('orario') as $message)
                <li>{{ $message }}</li>
                @endforeach
            </ul>
            @endif
        </div>
        <div class="input-form">
            {{ html()->label("Inserisci la durata dell'evento di disturbo: ", 'durata')->class(['label-input']) }}
            {{ html()->number('durata')->class(['text-input'])->id('durata') }}
            @if ($errors->first('durata'))
            <ul class="errors">
                @foreach ($errors->get('durata') as $message)
                <li>{{ $message }}</li>
                @endforeach
            </ul>
            @endif
        </div>
        <div class="input-form">
            {{ html()->label("Inserisci l'intensità dell'evento di disturbo: ", 'intensita')->class(['label-input']) }}
            {{ html()->number('intensita')->class(['text-input'])->id('intensita') }}
            @if ($errors->first('intensita'))
            <ul class="errors">
                @foreach ($errors->get('intensita') as $message)
                <li>{{ $message }}</li>
                @endforeach
            </ul>
            @endif
        </div>
        <div class="container-form-btn">
            <input type="submit" value="Aggiungi Evento"></input>
            <input type="reset" value="Svuota i campi"></input>
        </div>
        {{html()->form()->close()}}
        </div>  
    </div>
</div>
@endsection