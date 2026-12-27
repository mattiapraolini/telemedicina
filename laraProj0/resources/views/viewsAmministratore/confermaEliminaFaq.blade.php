@extends('layouts.amministratore')

@section('title', 'Elimina FAQ')

@section('content')
<div class="static">
<div class="static-user-container">
    <ul class="breadcrumb">
        <li><a href="{{ route('amministratore') }}">Home amministratore</a></li>
        <li><a href="{{ route('amm_faq') }}">FAQ</a></li>
        <li>Elimina FAQ</li>
    </ul>
    <h1>Amministratore - Elimina FAQ</h1>
    @isset($FAQDaEliminare)
    {{ html()->form('POST')->route('amm_eliminaFAQ')->open() }}
        @foreach ($FAQDaEliminare as $faq)
        <div class="faq">
            {{ html()->hidden('FAQDaEliminare[]')->value($faq->id) }}
            <p> <b>DOMANDA: {{ $faq->domanda }}?</b> </p> 
            <p> <b>RISPOSTA: </b> {{ $faq->risposta }}</p>
        </div>
        @endforeach

        <input type="submit" value="Elimina le FAQ elencate"></input>
    {{ html()->form()->close() }}

    {{ html()->form('GET')->route('amm_faq')->open() }}
    <input type="submit" value="Annulla l'eliminazione"></input>
    {{ html()->form()->close() }}
    
    @endisset()
    </div>
</div>
@endsection