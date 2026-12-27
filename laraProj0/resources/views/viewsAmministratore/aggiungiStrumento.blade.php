@extends('layouts.amministratore')

@section('title', 'Aggiungi Strumento Terapeutico')

@section('content')
<div class="static">
    <ul class="breadcrumb">
        <li><a href="{{ route('amministratore') }}">Home amministratore</a></li>
        <li><a href="{{ route('amm_strumenti') }}">Strumenti terapeutici</a></li>
        <li>Nuovo strumento terapeutico</li>
    </ul>
    <h1>Amministratore - Nuovo Strumento Terapeutico</h1>
    <div class="static-user-container">
    {{ html()->form('POST')->route('amm_validateNuovoStrumento')->class(['add-strumento-form'])->open() }}
    @csrf
    <div class="input-form">
            {{ html()->label("Nome: ", 'nome')->class(['label-input']) }}
            {{ html()->text('nome')->class(['text-input'])->id('nome') }}
            @if ($errors->first('nome'))
            <ul class="errors">
                @foreach ($errors->get('nome') as $message)
                <li>{{ $message }}</li>
                @endforeach
            </ul>
            @endif
        </div>
        <div class="input-form">
            {{ html()->label("Tipo: ", 'tipo')->class(['label-input']) }}
            {{ html()->select('tipo')->class(['text-input'])->id('tipo')->open() }}
                {{ html()->option("Farmacologica")->value('Farmacologica') }}
                {{ html()->option("Attività Riabilitativa")->value('Attività Riabilitativa') }}
            {{ html()->select()->close() }}
            @if ($errors->first('tipo'))
            <ul class="errors">
                @foreach ($errors->get('tipo') as $message)
                <li>{{ $message }}</li>
                @endforeach
            </ul>
            @endif
        </div>
        <div class="input-form">
            {{ html()->label("Descrizione: ", 'descrizione')->class(['label-input']) }}
            {{ html()->text('descrizione')->class(['text-input'])->id('descrizione') }}
            @if ($errors->first('descrizione'))
            <ul class="errors">
                @foreach ($errors->get('descrizione') as $message)
                <li>{{ $message }}</li>
                @endforeach
            </ul>
            @endif
        </div>
        <div>
            <input type="submit" value="Aggiungi strumento terapeutico"></input>
            <input type="reset" value="Svuota i campi"></input>
        </div>
        {{ html()->form()->close() }}
    </div>
    <div>
</div>
@endsection