@extends('layouts.amministratore')

@section('title', 'Aggiungi FAQ')

@section('content')
<div class="static">
    <ul class="breadcrumb">
        <li><a href="{{ route('amministratore') }}">Home amministratore</a></li>
        <li><a href="{{ route('amm_faq') }}">FAQ</a></li>
        <li>Aggiungi FAQ</li>
    </ul>
    <h1>Amministratore - Aggiungi FAQ</h1>
    <div class="static-user-container">
    {{ html()->form('POST')->route('amm_validateNuovoFAQ')->class(['add-faq-form'])->open() }}
    @csrf
    <div class="input-form">
            {{ html()->label("Domanda: ", 'domanda')->class(['label-input']) }}
            {{ html()->text('domanda')->class(['text-input'])->id('domanda') }}
            @if ($errors->first('domanda'))
            <ul class="errors">
                @foreach ($errors->get('domanda') as $message)
                <li>{{ $message }}</li>
                @endforeach
            </ul>
            @endif
        </div>
        <div class="input-form">
            {{ html()->label("Risposta: ", 'risposta')->class(['label-input']) }}
            {{ html()->textarea('risposta')->class(['text-input'])->id('risposta') }}
            @if ($errors->first('risposta'))
            <ul class="errors">
                @foreach ($errors->get('risposta') as $message)
                <li>{{ $message }}</li>
                @endforeach
            </ul>
            @endif
        </div>
        <div>
            <input type="submit" value="Aggiungi FAQ"></input>
            <input type="reset" value="Svuota i campi"></input>
        </div>
        {{ html()->form()->close() }}
    </div>
    </div>
</div>
@endsection