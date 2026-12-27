@extends('layouts.clinico')

@section('title', 'Associa disturbi')

@section('content')
<div class="static">
    <ul class="breadcrumb">
        <li><a href="{{ route('clinico') }}">Home clinico</a></li>
        <li><a href="{{ route('clin_pazienti') }}">Pazienti</a></li>
        <li>Associa Disturbi</li>
    </ul>
    <h1>Clinico - Associa Disturbi</h1>
    <div class="static-user-container">
    {{ html()->form('POST')->route('clin_validateAssociazioneDisturbi')->class(['add-disturbo-form'])->open() }}
    @csrf
    <div class="input-form">
        <table class="table">
            <tr>
                <th>DISTURBI ASSOCIATI IN PRECEDENZA</th>
            </tr>
            @foreach($disturbi_associati as $disturbo)
            <tr>
                <td><b>{{ $disturbo->nome }}: </b> {{$disturbo->descrizione}}</td>
                <td><input type="checkbox" value="{{ $disturbo->cod_disturbo_motorio }}" name="check[]" checked></td>
            </tr>
            @endforeach
        </table>
        <table class="table">
            <tr>
                <th>DISTURBI NON ASSOCIATI</th>
            </tr>
        @foreach($disturbi_non_associati as $disturbo)
            <tr>
                <td><b>{{ $disturbo->nome }}: </b> {{$disturbo->descrizione}}</td>
                <td><input type="checkbox" value="{{ $disturbo->cod_disturbo_motorio }}" name="check[]"></td>
            </tr>
        @endforeach
        </table>
    </div>
    {{ html()->hidden('cod_paziente')->value($cod_paziente)->id('cod_paziente') }}
    <input type="submit" id="aggiungi-disturbo" value="Associa">
    <input type="reset" id="reset-disturbi" value="Annulla">
    {{html()->form()->close()}}
    </div>
</div>
@endsection