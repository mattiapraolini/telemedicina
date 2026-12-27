@extends('layouts.paziente')

@section('title', 'Cartella Clinica')

@section('content')
<div class="static">
    <ul class="breadcrumb">
        <li><a href="{{ route('paziente') }}">Home paziente</a></li>
        <li>Catella Clinica</li>
    </ul>
    
    <h1>{{ Auth::user()->name }} {{ Auth::user()->surname }} - Cartella Clinica</h1>
    <div class="static-user-container">
    <div class="view-data">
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
    </div>
    <h2>Eventi di disturbo motorio</h2>
    @if(!$eventi->isEmpty())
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
    </div>
</div>
@endsection