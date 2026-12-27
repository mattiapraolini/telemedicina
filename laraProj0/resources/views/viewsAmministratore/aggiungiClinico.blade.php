@extends('layouts.amministratore')

@section('title', 'Aggiungi Clinico')
    
@section('content')
<div class="static">
    <ul class="breadcrumb">
        <li><a href="{{ route('amministratore') }}">Home amministratore</a></li>
        <li><a href="{{ route('amm_clinici') }}">Clinici</a></li>
        <li>Aggiungi clinico</li>
    </ul>
    <h1>Amministratore - Aggiungi Clinico</h1>
    <div class="static-user-container">
    <div class="container-add-form">
        {{ html()->form('POST')->route('amm_validateNuovoClinico')->class(['add-clinico-form'])->id('addClinico')->open() }}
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
            {{ html()->label("Cognome: ", 'cognome')->class(['label-input']) }}
            {{ html()->text('cognome')->class(['text-input'])->id('cognome') }}
            @if ($errors->first('cognome'))
            <ul class="errors">
                @foreach ($errors->get('cognome') as $message)
                <li>{{ $message }}</li>
                @endforeach
            </ul>
            @endif
        </div>
        <div class="input-form">
            {{ html()->label("Username: ", 'username')->class(['label-input']) }}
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
            {{ html()->label("Password: ", 'password')->class(['label-input']) }}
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
            {{ html()->label("E-mail: ", 'email')->class(['label-input']) }}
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
            {{ html()->label("Data di nascita: ", 'data_di_nascita')->class(['label-input']) }}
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
            {{ html()->label("Ruolo: ", 'ruolo')->class(['label-input']) }}
            {{ html()->select('ruolo')->class(['text-input'])->id('ruolo')->open() }}
                {{ html()->option("Medico")->value('medico') }}
                {{ html()->option("Fisioterapista")->value('fisioterapista') }}
            {{ html()->select()->close() }}
            @if ($errors->first('ruolo'))
            <ul class="errors">
                @foreach ($errors->get('ruolo') as $message)
                <li>{{ $message }}</li>
                @endforeach
            </ul>
            @endif
        </div>
        <div class="input-form">
            {{ html()->label("Specializzazione: ", 'specializzazione')->class(['label-input']) }}
            {{ html()->text('specializzazione')->class(['text-input'])->id('specializzazione') }}
            @if ($errors->first('specializzazione'))
            <ul class="errors">
                @foreach ($errors->get('specializzazione') as $message)
                <li>{{ $message }}</li>
                @endforeach
            </ul>
            @endif
        </div>
        <div>
            <input type="submit" value="Aggiungi Clinico"></input>
            <input type="reset" value="Svuota i campi"></input>
        </div>
        {{ html()->form()->close() }}
        </div>
    </div>
</div>
@endsection 