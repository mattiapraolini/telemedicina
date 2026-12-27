@extends('layouts.clinico')

@section('title', 'Modifica Terapia')

@section('scripts')
@parent
<script src="{{ asset('js/functions.js') }}" ></script>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>

<script>
    displaySelectByRadioChoice();
</script>
@endsection

@section('content')
<div class="static">
    <ul class="breadcrumb">
        <li><a href="{{ route('clinico') }}">Home clinico</a></li>
        <li><a href="{{ route('clin_pazienti') }}">Pazienti</a></li>
        <li>Modifica Terapia</li>
    </ul>
    <h1>Clinico - Aggiorna Terapia</h1>
    <div class="static-user-container">
    {{ html()->form('POST')->route('clin_validateNuovaTerapia')->class(['modify-terapia-form'])->open() }}
    @csrf
    <input type="radio" name="tipo" value="Riabilitativa">Riabilitativa</input>
    <input type="radio" name="tipo" value="Farmacologica">Farmacologica</input>
    <div id="container-terapia" style="display:none">
        <div class="select-strumento" id="Riabilitativa" style="display:none">
            {{ html()->label("Seleziona il nome : ", 'nome_strumento_riabilitativo')->class(['label-input']) }}
            {{ html()->select('nome_strumento_riabilitativo')->class(['input'])->open() }}
                <option value="non_presente" disabled selected hidden>Scegli uno strumento terapeutico riabilitativo</option>
            @foreach ($strumento_riabilitativo as $strumento)
                {{ html()->option($strumento->nome. " - ". $strumento->descrizione)->value($strumento->cod_strumento) }}
            @endforeach
            {{ html()->select()->close() }}
        </div>
        <div class="select-strumento" id="Farmacologica" style="display:none">
            {{ html()->label("Seleziona il nome : ", 'nome_strumento_farmacologico')->class(['label-input']) }}
            {{ html()->select('nome_strumento_farmacologico')->class(['input'])->open() }}
                <option value="non_presente" disabled selected hidden>Scegli uno strumento terapeutico farmacologico</option>
            @foreach ($strumento_farmacologico as $strumento)
                {{ html()->option($strumento->nome. " - ". $strumento->descrizione)->value($strumento->cod_strumento) }}
            @endforeach
            {{ html()->select()->close() }}
        </div>
        <div class="nota" id="nota">
            {{ html()->label("Nota : ", 'nota')->class(['label-input']) }}
            {{ html()->textarea('nota')->class(['input'])->id('nota') }}
        </div> 
        {{ html()->hidden('cod_paziente')->value($paziente_selezionato)->id('cod_paziente') }}
        <input type="submit" value="Aggiorna Terapia">
        <input type="reset" id="annulla" value="Annulla">
    </div>
    @if ($errors->first('nome_strumento_farmacologico'))
        <ul class="errors">
            @foreach ($errors->get('nome_strumento_farmacologico') as $message)
            <li>{{ $message }}</li>
            @endforeach
        </ul>
    @endif
    @if ($errors->first('nome_strumento_riabilitativo'))
        <ul class="errors">
            @foreach ($errors->get('nome_strumento_riabilitativo') as $message)
            <li>{{ $message }}</li>
            @endforeach
        </ul>
    @endif
    @if ($errors->first('nota'))
        <ul class="errors">
            @foreach ($errors->get('nota') as $message)
            <li>{{ $message }}</li>
            @endforeach
        </ul>
    @endif

    {{ html()->form()->close() }}
    </div>
</div>
@endsection