@extends('layouts.paziente')

@section('title', 'Messaggi')


@section('scripts')
@parent
<script src="{{ asset('js/functions.js') }}" ></script>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>

<script>
    disableMessageButtonsWithRadio();
</script>
@endsection

@section('content')
<div class="static">
    <ul class="breadcrumb">
        <li><a href="{{ route('paziente') }}">Home paziente</a></li>
        <li><a href="{{ route('paz_messaggi') }}">Messaggi</a></li>
        <li>Messaggi ricevuti</li>
    </ul>
    <h1>Paziente - Messaggi ricevuti</h1>
    <div class="static-user-container">
    {{ html()->form('GET')->route('paz_visualizzaMessaggio')->class(['view-messaggi-ricevuti'])->open() }}
    @csrf
    @if($messaggiRicevuti->isEmpty())
        <p> Non ci sono messaggi ricevuti </p>
    @else
        <div class="view-messaggi">
            <table class="table">
                <tr>
                    <th>OGGETTO</th><th>ORARIO</th>
                </tr>
                @foreach($messaggiRicevuti as $messaggio)
                <tr>
                    @if($messaggio->letta)
                        <td>{{ $messaggio->oggetto }}</td>
                        <td>{{ $messaggio->orario }}</td>
                    @else
                        <td><b>{{ $messaggio->oggetto }}</b></td>
                        <td><b>{{ $messaggio->orario }}</b></td>
                    @endif
                    <td><input type="radio" name="messaggio" value="{{ $messaggio->cod_messaggio }}"></td>
                </tr>
                @endforeach
            </table>

            @include('pagination.paginator', ['paginator' => $messaggiRicevuti])

            {{ html()->hidden('canAnswer')->value(1) }}
            <input type="submit" value="Visualizza Messaggio" id="visualizzaMessaggio-btn" disabled></input>
            {{html()->form()->close()}}
            {{ html()->form('GET')->route('paz_messaggi')->open() }}
            <input type="submit" value="Indietro"></input>
            {{ html()->form()->close() }}
        </div>
    @endif
</div>
@endsection