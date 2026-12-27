@extends('layouts.amministratore')

@section('title', 'Modifica FAQ')

@section('content')
<div class="static">
    <ul class="breadcrumb">
        <li><a href="{{ route('amministratore') }}">Home amministratore</a></li>
        <li><a href="{{ route('amm_faq') }}">FAQ</a></li>
        <li>Modifica FAQ</li>
    </ul>
    <h1>Amministratore - Modifica FAQ</h1>
    <div class="static-user-container">
    {{ html()->form('POST')->route('amm_validateModificaFAQ')->class(['add-faq-form'])->open() }}
    @csrf
    <div class="input-form">
            {{ html()->label("Domanda: ", 'domanda')->class(['label-input']) }}
            {{ html()->text('domanda')->class(['text-input'])->value($faq->domanda)->id('domanda') }}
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
            {{ html()->textarea('risposta')->class(['text-input'])->value($faq->risposta)->id('risposta') }}
            @if ($errors->first('risposta'))
            <ul class="errors">
                @foreach ($errors->get('risposta') as $message)
                <li>{{ $message }}</li>
                @endforeach
            </ul>
            @endif
        </div>
        {{ html()->hidden('id')->value($faq->id)->id('id') }}
        <div>
            <input type="submit" value="Modifica FAQ"></input>
            <input type="reset" value="Svuota i campi"></input>
        </div>
        {{ html()->form()->close() }}
    </div>
    </div>
</div>
@endsection