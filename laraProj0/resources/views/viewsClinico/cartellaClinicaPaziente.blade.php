@extends('layouts.clinico')

@section('title', 'Cartella clinica Paziente')

@section('content')
<div class="static">
    <ul class="breadcrumb">
        <li><a href="{{ route('clinico') }}">Home clinico</a></li>
        <li><a href="{{ route('clin_pazienti') }}">Pazienti</a></li>
        <li>Cartella clinica</li>
    </ul>
    <h1>Clinico - Cartella Clinica</h1>
    <div class="static-user-container">
    <div class="view-cartella-paziente">
    <h2>Dati anagrafici</h2>    
    @isset($paziente)
        <table class="table">
            <tr>
                <th>NOME</th><th>COGNOME</th><th>DATA DI NASCITA</th><th>GENERE</th><th>INDIRIZZO</th><th>TELEFONO</th><th>EMAIL</th>
            </tr>
            <tr>
                <td>{{ $paziente->name }}</td><td>{{ $paziente->surname }}</td><td>{{ $paziente->data_di_nascita }}</td><td>{{ $paziente->genere }}</td><td>{{ $paziente->indirizzo }}</td><td>{{ $paziente->telefono }}</td><td>{{ $paziente->email }}</td>
            </tr>
        </table>    
    @endisset
    <h2>Eventi di disturbo motorio</h2>
    @if(!$eventi->isEmpty())
        <form action="{{ route('clin_showCartellaClinica') }}" method="GET" id="filterForm">
            {{ html()->hidden('fromSelf')->value(1) }}
            {{ html()->hidden('paziente')->value($paziente->cod_paziente) }}
            <div class="select-disturbo">
                {{ html()->label("Seleziona il tipo di disturbo: ", 'disturbo')->class(['label-input']) }}
                {{ html()->select('disturbo')->class(['input', 'filterInput'])->open() }}
                    <option value="" disabled selected hidden>Scegli un disturbo</option>
                    @foreach ($disturbi as $disturbo)
                        {{ html()->option($disturbo->nome. " - " .$disturbo->descrizione)->value($disturbo->cod_disturbo_motorio) }}
                    @endforeach
                {{ html()->select()->open() }}
            </div>
            <div class="min" id="min">
                {{ html()->label("Int. minima: ", 'intens_min')->class(['label-input']) }}
                {{ html()->number('intens_min')->class(['input', 'filterInput'])->value(1)->id('intens_min') }}
            </div> 
            <div class="max" id="max">
                {{ html()->label("Int. massima : ", 'intens_max')->class(['label-input']) }}
                {{ html()->number('intens_max')->class(['input', 'filterInput'])->value(10)->id('intens_max') }}
            </div>
            <div class="filterSubmit">
            <input type="submit" value="Applica filtro">
            </div>
            <div id ="filterErrors">
            @if ($errors->first('intens_min'))
            <ul class="errors">
                @foreach ($errors->get('intens_min') as $message)
                <li>{{ $message }}</li>
                @endforeach
            </ul>
            @endif
            @if ($errors->first('intens_max'))
            <ul class="errors">
                @foreach ($errors->get('intens_max') as $message)
                <li>{{ $message }}</li>
                @endforeach
            </ul>
            @endif 
            </div>
        </form>
        <table class="table">
            <tr>
                <th>NOME DISTURBO</th><th>ORARIO</th><th>INTENSITA</th><th>DURATA</th>
            </tr>
            @foreach($eventi as $evento)
            <tr>
                <td>{{ $evento->nome }}</td>
                <td>{{ $evento->orario }}</td>
                <td>{{ $evento->intensita }}</td>
                <td>{{ $evento->durata }}</td>
            </tr>
            @endforeach   
        </table>
        {{ html()->hidden('paziente')->value($paziente->cod_paziente) }}
        <!--Paginazione-->
        @include('pagination.paginator', ['paginator' => $eventi])
    @else
        <p>Non ci sono eventi di disturbo motorio per questo paziente</p>
    @endif

    <h2>Terapie</h2>
    @if(empty($terapia_farmacologica) and empty($terapia_riabilitativa))
        <p>Non ci sono terapie per questo paziente</p>
    @else
        @isset($terapia_farmacologica)    
            <h3>Descrizione Terapia Farmacologica</h3>
            <p><b>{{ $terapia_farmacologica->nome }}:</b> {{ $terapia_farmacologica->descrizione }}</p>
            <p>NOTA: {{$terapia_farmacologica->nota}}</p>
        @endisset
        @isset($terapia_riabilitativa)
            <h3>Descrizione Terapia Riabilitativa</h3>
            <p><b>{{ $terapia_riabilitativa->nome }}:</b> {{ $terapia_riabilitativa->descrizione }}</p>
            <p>NOTA: {{$terapia_riabilitativa->nota}}</p>
        @endisset
    @endif
        <form method="GET" action="{{ route('clin_pazienti') }}">
            <input type="submit" value="Torna alla lista dei pazienti"></input>
        </form>
        </div>
    </div>
</div>
@endsection