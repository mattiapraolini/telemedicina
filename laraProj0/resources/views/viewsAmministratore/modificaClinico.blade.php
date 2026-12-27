@extends('layouts.amministratore')

@section('title', 'Modifica Clinico')

@section('content')
<div class="static">
    <ul class="breadcrumb">
        <li><a href="{{ route('amministratore') }}">Home amministratore</a></li>
        <li><a href="{{ route('amm_clinici') }}">Clinici</a></li>
        <li>Modifica clinico</li>
    </ul>
    <h1>Amministratore - Modifica Clinico</h1>
    <div class="static-user-container">
        {{ html()->form('POST')->route('amm_validateModificaClinico')->class(['add-clinico-form'])->open() }}
        @csrf
        <div class="input-form">
            {{ html()->label("Nome: ", 'nome')->class(['label-input']) }}
            {{ html()->text('nome')->class(['text-input'])->value($clinico->name)->id('nome') }}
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
            {{ html()->text('cognome')->class(['text-input'])->value($clinico->surname)->id('cognome') }}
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
            {{ html()->text('username')->class(['text-input'])->value($clinico->username)->id('username') }}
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
            {{ html()->password('password')->class(['text-input'])->value($clinico->password)->id('password') }}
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
            {{ html()->email('email')->class(['text-input'])->value($clinico->email)->id('email') }}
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
            {{ html()->date('data_di_nascita')->class(['text-input'])->value(strval($clinico->data_di_nascita))->id('data_di_nascita') }}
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
            {{ html()->select('ruolo')->class(['input'])->id('ruolo')->open() }}
                @if($clinico->ruolo == 'medico')
                    {{ html()->option("Medico")->value('medico')->selected() }}
                    {{ html()->option("Fisioterapista")->value('fisioterapista') }}
                @else
                    {{ html()->option("Medico")->value('medico') }}
                    {{ html()->option("Fisioterapista")->value('fisioterapista')->selected() }}
                @endif 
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
            {{ html()->text('specializzazione')->class(['text-input'])->value($clinico->specializzazione)->id('specializzazione') }}
            @if ($errors->first('specializzazione'))
            <ul class="errors">
                @foreach ($errors->get('specializzazione') as $message)
                <li>{{ $message }}</li>
                @endforeach
            </ul>
            @endif
        </div>
            {{ html()->hidden('cod_clinico')->value($clinico->cod_clinico)->id('cod_clinico') }}
            {{ html()->hidden('id')->value($clinico->id)->id('id') }}
        <div>
            <input type="submit" value="Modifica Clinico"></input>
            <input type="reset" value="Svuota i campi"></input>
        </div>
        {{ html()->form()->close() }}
    </div>
</div>
@endsection 