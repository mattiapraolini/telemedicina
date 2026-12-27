@extends('layouts.public')

@section('title', 'FAQ')
@section('scripts')
@parent
<script src="{{ asset('js/functions.js') }}" ></script>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script>
    showFaq();
</script>
@endsection
@section('content')

<div id="faqs-container">
    <div class="static">
    <h1>FAQ</h1>
    @isset($faqs)
        <div class="faqs">
            <table class="domande">
            @foreach ($faqs as $faq)
                <tr id="domanda{{$faq->id}}" class="domanda">
                    <td class="scritta"> <b> ➣ {{ $faq->domanda }}</b> </td><td id="domanda-attiva"><i class="fa-solid fa-angle-right"></i></td>
                </tr>
            @endforeach
            </table>
            <div class="risposte">
            @foreach ($faqs as $faq)
                <div id="risposta{{$faq->id}}" class="risposta" style="display:none">
                    <p>{{ $faq->risposta }}</p>
                </div>
            @endforeach
            </div>
        </div>
    @endisset() 
    </div>
</div>
@endsection