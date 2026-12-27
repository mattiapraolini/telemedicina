@extends('layouts.clinico')

@section('title', 'Aggiungi Paziente')

@section('content')
<div class="static">
    <ul class="breadcrumb">
        <li><a href="{{ route('clinico') }}">Home clinico</a></li>
        <li><a href="{{ route('clin_pazienti') }}">Pazienti</a></li>
        <li>Aggiungi paziente</li>
    </ul>
    <h1>Clinico - Aggiungi paziente</h1>
    <div class="static-user-container">
    <div class="container-add-evento-disturbi">
        {{ html()->form('POST')->route('clin_validateNuovoPaziente')->class(['add-data-paziente-form'])->open() }}
        @csrf
        <div class="input-form">
            {{ html()->label("Nome ", 'name')->class(['label-input']) }}
            {{ html()->text('name')->class(['text-input'])->id('name') }}
            @if ($errors->first('name'))
            <ul class="errors">
                @foreach ($errors->get('name') as $message)
                <li>{{ $message }}</li>
                @endforeach
            </ul>
            @endif
        </div>
        <div class="input-form">
            {{ html()->label("Cognome: ", 'surname')->class(['label-input']) }}
            {{ html()->text('surname')->class(['text-input'])->id('surname') }}
            @if ($errors->first('surname'))
            <ul class="errors">
                @foreach ($errors->get('surname') as $message)
                <li>{{ $message }}</li>
                @endforeach
            </ul>
            @endif
        </div>
        <div class="input-form">
            {{ html()->label('Data di nascita', 'data_di_nascita')->class(['label-input']) }}
            {{ html()->date('data_di_nascita')->class(['text-input'])->id('data_di_nascita') }}
            @if ($errors->first('data_di_nascita'))
            <ul class="errors">
                @foreach ($errors->get('data_di_nascita') as $message)
                <li>{{ $message }}</li>
                @endforeach
            </ul>
            @endif
        </div>
        <div class="input-form">
            {{ html()->label('Genere', 'genere')->class(['label-input']) }}
            {{ html()->select('genere')->class(['text-input'])->id('genere')->open() }}
            @foreach ($generi as $genere)
                {{ html()->option($genere)->value($genere) }}
            @endforeach
            {{ html()->select()->close() }}
            @if ($errors->first('genere'))
            <ul class="errors">
                @foreach ($errors->get('genere') as $message)
                <li>{{ $message }}</li>
                @endforeach
            </ul>
            @endif
        </div>
        <div class="input-form">
            {{ html()->label('Telefono', 'telefono')->class(['label-input']) }}
            <input type="tel" name="telefono" id="telefono" class="text-input">
            
            @if ($errors->first('telefono'))
            <ul class="errors">
                @foreach ($errors->get('telefono') as $message)
                <li>{{ $message }}</li>
                @endforeach
            </ul>
            @endif
        </div>
        <div class="input-form">
            {{ html()->label('Indirizzo', 'indirizzo')->class(['label-input']) }}
            {{ html()->text('indirizzo')->class(['text-input'])->id('indirizzo') }}
            @if ($errors->first('indirizzo'))
            <ul class="errors">
                @foreach ($errors->get('indirizzo') as $message)
                <li>{{ $message }}</li>
                @endforeach
            </ul>
            @endif
        </div>
        <div class="input-form">
            {{ html()->label('Email', 'email')->class(['label-input']) }}
            {{ html()->email('email')->class(['text-input'])->id('email') }}
            @if ($errors->first('email'))
            <ul class="errors">
                @foreach ($errors->get('email') as $message)
                <li>{{ $message }}</li>
                @endforeach
            </ul>
            @endif
        </div>
        <div class="input-form">
            {{ html()->label('Username', 'username')->class(['label-input']) }}
            {{ html()->text('username')->class(['text-input'])->id('username') }}
            @if ($errors->first('username'))
            <ul class="errors">
                @foreach ($errors->get('username') as $message)
                <li>{{ $message }}</li>
                @endforeach
            </ul>
            @endif
        </div>
        <div class="input-form">
            {{ html()->label('Password', 'password')->class(['label-input']) }}
            {{ html()->password('password')->class(['text-input'])->id('password') }}
            @if ($errors->first('password'))
            <ul class="errors">
                @foreach ($errors->get('password') as $message)
                <li>{{ $message }}</li>
                @endforeach
            </ul>
            @endif
        </div>
        <div class="input-form">
            {{ html()->label("Seleziona i disturbi elencati: ", 'disturbo')->class(['label-input']) }}
            {{ html()->select('disturbo[]')->class(['input'])->id('disturbo')->multiple()->open() }}
            @foreach ($disturbi as $disturbo)
                {{ html()->option($disturbo->nome)->value($disturbo->cod_disturbo_motorio) }}
            @endforeach
            {{ html()->select()->close() }}
            @if($errors->first('disturbo'))
            <ul class="errors">
                @foreach ($errors->get('disturbo') as $message)
                <li>{{ $message }}</li>
                @endforeach
            </ul>
            @endif
        </div>
        <div class="button-submit">
        <input type="submit" id="aggiungi" value="Aggiungi">
        <input type="reset" value="Svuota i campi"></input>
        </div>  
        {{ html()->form()->close() }}
    </div>
    </div>
</div>
@endsection