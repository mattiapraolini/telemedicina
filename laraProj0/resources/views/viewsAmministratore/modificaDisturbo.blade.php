@extends('layouts.amministratore')

@section('title', 'Modifica Disturbo')

@section('content')
<div class="static">
<ul class="breadcrumb">
        <li><a href="{{ route('amministratore') }}">Home amministratore</a></li>
        <li><a href="{{ route('amm_disturbi') }}">Disturbi</a></li>
        <li>Modifica disturbo</li>
    </ul>
    <h1>Amministratore - Modifica Disturbo</h1>
    <div class="static-user-container">
        {{ html()->form('POST')->route('amm_validateModificaDisturbo')->class(['add-disturbo-form'])->open() }}
        @csrf
        <div class="input-form">
                {{ html()->label("Nome: ", 'nome')->class(['label-input']) }}
                {{ html()->text('nome')->class(['text-input'])->value($disturbo->nome)->id('nome') }}
                @if ($errors->first('nome'))
                <ul class="errors">
                    @foreach ($errors->get('nome') as $message)
                    <li>{{ $message }}</li>
                    @endforeach
                </ul>
                @endif
            </div>
            <div class="input-form">
                {{ html()->label("Descrizione: ", 'descrizione')->class(['label-input']) }}
                {{ html()->textarea('descrizione')->class(['text-input'])->value($disturbo->descrizione)->id('descrizione') }}
                @if ($errors->first('descrizione'))
                <ul class="errors">
                    @foreach ($errors->get('descrizione') as $message)
                    <li>{{ $message }}</li>
                    @endforeach
                </ul>
                @endif
            </div>
            {{ html()->hidden('cod_disturbo_motorio')->value($disturbo->cod_disturbo_motorio)->id('cod_disturbo_motorio') }}
            <div>
                <input type="submit" value="Modifica Disturbo"></input>
                <input type="reset" value="Svuota i campi"></input>
            </div>
        {{ html()->form()->close() }}
    </div>
</div>
@endsection