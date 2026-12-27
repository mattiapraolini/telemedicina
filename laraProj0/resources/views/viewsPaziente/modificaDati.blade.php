@extends('layouts.paziente')

@section('title', 'Modifica Dati')

@section('content')
<div class="static">
    <ul class="breadcrumb">
        <li><a href="{{ route('paziente') }}">Home paziente</a></li>
        <li><a href="{{ route('paz_iTuoiDati') }}">I tuoi dati</a></li>
        <li>Modifica Dati</li>
    </ul>
    <div class="static-user-container">
    <!-- <div class="container-modify-data"> -->
        {{ html()->form('POST')->route('paz_validateModificaDati')->class(['modify-data-paziente-form'])->open() }}
        @csrf
        <div class="input-form">
            {{ html()->label('Nome', 'name')->class(['label-input']) }}
            {{ html()->text('name')->class(['text-input'])->value($paziente->name)->id('name') }}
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
            {{ html()->text('surname')->class(['text-input'])->value($paziente->surname)->id('surname') }}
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
            {{ html()->date('data_di_nascita')->class(['text-input'])->value($paziente->data_di_nascita)->id('data_di_nascita') }}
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
            {{ html()->select('genere')->class(['text-input'])->value($paziente->genere)->id('genere')->open() }}
            @foreach ($generi as $genere)
                @if ($paziente->genere == $genere)
                    {{ html()->option($genere)->value($genere)->selected() }}
                @else
                    {{ html()->option($genere)->value($genere) }}
                @endif 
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
            {{ html()->text('telefono')->class(['text-input'])->value($paziente->telefono)->id('telefono') }}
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
            {{ html()->text('indirizzo')->class(['text-input'])->value($paziente->indirizzo)->id('indirizzo') }}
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
            {{ html()->email('email')->class(['text-input'])->value($paziente->email)->id('email') }}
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
            {{ html()->text('username')->class(['text-input'])->value($paziente->username)->id('username')->disabled() }}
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
            {{ html()->hidden('cod_paziente')->class(['text-input'])->value($paziente->cod_paziente)->id('cod_paziente') }}
            {{ html()->hidden('id')->class(['text-input'])->value($paziente->id)->id('id') }}
            {{ html()->hidden('id_utente')->class(['text-input'])->value($paziente->id_utente)->id('id_utente') }}
            {{ html()->hidden('cod_clinico')->class(['text-input'])->value($paziente->cod_clinico)->id('cod_clinico') }}
            {{ html()->hidden('tipo')->class(['text-input'])->value($paziente->tipo)->id('tipo') }}
        </div>
        <input type="submit" value="Conferma modifica">
        <input type="reset" value="Reset">
        {{ html()->form()->close() }}
        <!-- </div> -->
    </div>
    </div>
</div>
@endsection