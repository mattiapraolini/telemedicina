@extends('layouts.clinico')

@section('title', 'Messaggi')


@section('scripts')
@parent
<script src="{{ asset('js/functions.js') }}" ></script>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>

<script>
    disableButtonsWithRadio();
    dataCurrent();
</script>
@endsection

@section('content')
<div class="static">
    <ul class="breadcrumb">
        <li><a href="{{ route('clinico') }}">Home paziente</a></li>
        <li><a href="{{ route('clin_messaggi') }}">Messaggi</a></li>
        <li>Invia Messaggio</li>
    </ul>
    <h1>Clinico - Invia Messaggio</h1>
    <div class="static-user-container">
    {{ html()->form('POST')->route('clin_validateNuovoMessaggio')->class(['view-invio-messaggi'])->open() }}
    @csrf
    
        <div class="input-form">
            {{ html()->label("I TUOI PAZIENTI: ", 'paziente')->class(['label-input']) }}
            {{ html()->select('paziente[]')->class(['input'])->id('paziente')->multiple()->open() }}
            @foreach ($pazienti_del_clinico as $pazienti)
                {{ html()->option($pazienti->name .' '.$pazienti->surname)->value($pazienti->cod_paziente) }}
            @endforeach
            {{ html()->select()->close() }}
            @if($errors->first('paziente'))
            <ul class="errors">
                @foreach ($errors->get('paziente') as $message)
                <li>{{ $message }}</li>
                @endforeach
            </ul>
            @endif
        </div>
        <div class="input-form">
            {{ html()->label('Oggetto: ', 'oggetto')->class(['label-input']) }}
            {{ html()->text('oggetto')->class(['text-input'])->id('oggetto') }}
            @if ($errors->first('oggetto'))
            <ul class="errors">
                @foreach ($errors->get('oggetto') as $message)
                <li>{{ $message }}</li>
                @endforeach
            </ul>
            @endif
        </div>
        <div class="input-form">
            {{ html()->label('Corpo del messaggio: ', 'corpo')->class(['label-input']) }}
            {{ html()->textarea('corpo')->class(['text-input'])->id('corpo') }}
            @if ($errors->first('corpo'))
            <ul class="errors">
                @foreach ($errors->get('corpo') as $message)
                <li>{{ $message }}</li>
                @endforeach
            </ul>
            @endif
        </div>
        <div class="input-form">
            <input type="hidden" id="orario" name="orario">        
        </div>
        <input type="submit" id="invia_messaggio btn" value="Invia">
        <input type="reset" id="annulla" value="Annulla">
        {{ html()->form()->close() }}
    {{ html()->form('GET')->route('clin_messaggi')->open() }}
        <input type="submit" value="Indietro"></input>
    {{ html()->form()->close() }}
    </div>
    
</div>
@endsection