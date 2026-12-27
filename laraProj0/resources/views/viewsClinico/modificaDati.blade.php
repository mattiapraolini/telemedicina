@extends('layouts.clinico')

@section('title', 'Modifica Dati')

@section('content')
<div class="static">
    <ul class="breadcrumb">
        <li><a href="{{ route('clinico') }}">Home paziente</a></li>
        <li><a href="{{ route('clin_iTuoiDati') }}">I tuoi dati</a></li>
        <li>Modifica Dati</li>
    </ul>
    <div class="static-user-container">
    <!-- <div class="container-modify-data"> -->
        {{ html()->form('POST')->route('clin_validateModificaDati')->class(['modify-data-clinico-form'])->open() }}
        @csrf
        <div class="input-form">
            {{ html()->label('Nome', 'name')->class(['label-input']) }}
            {{ html()->text('name')->class(['text-input'])->value($clinico->name)->id('name')->disabled() }}
            @if ($errors->first('name'))
            <ul class="errors">
                @foreach ($errors->get('name') as $message)
                <li>{{ $message }}</li>
                @endforeach
            </ul>
            @endif
        </div>

        <div class="input-form">
            {{ html()->label('Cognome', 'surname')->class(['label-input']) }}
            {{ html()->text('surname')->class(['text-input'])->value($clinico->surname)->id('surname')->disabled() }}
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
            {{ html()->date('data_di_nascita')->class(['text-input'])->value($clinico->data_di_nascita)->id('data_di_nascita')->disabled() }}
            @if ($errors->first('data_di_nascita'))
            <ul class="errors">
                @foreach ($errors->get('data_di_nascita') as $message)
                <li>{{ $message }}</li>
                @endforeach
            </ul>
            @endif
        </div>

        <div class="input-form">
            {{ html()->label('Email', 'email')->class(['label-input']) }}
            {{ html()->email('email')->class(['text-input'])->value($clinico->email)->id('email')->disabled() }}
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
            {{ html()->text('username')->class(['text-input'])->value($clinico->username)->id('username')->disabled() }}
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
            {{ html()->label('Conferma Password', 'conferma_password')->class(['label-input']) }}
            {{ html()->password('conferma_password')->class(['text-input'])->id('conferma_password') }}
            @if ($errors->first('conferma_password'))
            <ul class="errors">
                @foreach ($errors->get('conferma_password') as $message)
                <li>{{ $message }}</li>
                @endforeach
            </ul>
            @endif
        </div>

        <div class="input-form">
            {{ html()->hidden('cod_paziente')->class(['text-input'])->value($clinico->cod_paziente)->id('codice') }}
            {{ html()->hidden('id')->class(['text-input'])->value($clinico->id)->id('id') }}
            {{ html()->hidden('id_utente')->class(['text-input'])->value($clinico->id_utente)->id('id_utente') }}
            {{ html()->hidden('tipo')->class(['text-input'])->value($clinico->tipo)->id('tipo') }}
        </div>
        <input type="submit" value="Modifica">
        <input type="reset" id="annulla" value="Reset">
        {{ html()->form()->close() }}
        <!-- </div> -->
    </div>
    </div>
</div>
@endsection
