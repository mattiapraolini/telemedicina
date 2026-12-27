@extends('layouts.clinico')

@section('title', 'Pazienti')


@section('scripts')
@parent
<script src="{{ asset('js/functions.js') }}" ></script>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>

<script>
    disableButtonsWithRadio();
</script>
@endsection


@section('content')
<div class="static">
    <ul class="breadcrumb">
        <li><a href="{{ route('clinico') }}">Home clinico</a></li>
        <li>Pazienti</li>
    </ul>
    <h1>Clinico - Pazienti</h1>
    <div class="static-user-container">
    <div class="view-pazienti">
        @isset($pazienti_del_clinico)
        <form method="GET" action="{{route('clin_aggiungiPaziente')}}" class="form-pazienti" id="list-pazienti">
                <table class="table"> 
                    <tr>
                    <th>NOMINATIVO</th><th>USERNAME</th><th>SESSO</th><th>DATA DI NASCITA</th><th>INDIRIZZO</th><th>EMAIL</th><th>TELEFONO</th>
                    </tr>
                    @foreach($pazienti_del_clinico as $paz)
                    <tr>
                        <td>{{ $paz->name }} {{ $paz->surname }}</td>
                        <td>{{ $paz->username }}</td>
                        <td>{{ $paz->genere }}</td>
                        <td>{{ $paz->data_di_nascita }}</td>
                        <td>{{ $paz->indirizzo }}</td>
                        <td>{{ $paz->email }}</td>
                        <td>{{ $paz->telefono }}</td>
                        <td><input type="radio" name="paziente" value="{{ $paz->cod_paziente }}"></td>
                    </tr>
                    @endforeach
                </table>
            {{ html()->hidden('fromSelf')->value(0) }}
            <input type="submit" id="aggiungi" value="Aggiungi paziente"></input>
            <input type="submit" disabled value="Visualizza cartella clinica" formaction="{{route('clin_showCartellaClinica')}}" id="cartellaClinica-btn"></input>
            <input type="submit" disabled value="Aggiungi terapia" formaction="{{route('clin_aggiungiTerapia')}}" id="terapia-btn" ></input>
            <input type="submit" disabled value="Associa disturbo" formaction="{{route('clin_associaDisturbi')}}" id="disturbo-btn" ></input>
        </form>
        @endisset()
    </div>
    </div> 
</div>
@endsection