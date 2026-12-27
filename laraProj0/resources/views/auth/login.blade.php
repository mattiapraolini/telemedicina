@extends('layouts.login')

@section('title', 'Accedi')

@section('content')      
<div id="left-login-container">
    <h1>Benvenuto</h1>
    <p>Inserisci Usarname e Password per accedere a tutte le funzionalità.</p>
</div>
<div id="right-login-container">
    <div class="login-form-container">
        <h2>Sei registato?</h2>
        <h3>Accedi ora!</h3>
        {{ html()->form('POST')->route('login')->class(['contact-form'])->open() }}
            <div  class="wrap-input">
                {{ html()->label('Username', 'username')->class(['label-input']) }}
                {{ html()->text('username')->class(['input'])->id('username') }}
                @if ($errors->first('username'))
                <ul class="errors">
                    @foreach ($errors->get('username') as $message)
                    <li>{{ $message }}</li>
                    @endforeach
                </ul>
                @endif
            </div> 
            <div  class="wrap-input">
                {{ html()->label('Password', 'password')->class(['label-input']) }}
                {{ html()->password('password')->class(['input'])->id('password') }}
                @if ($errors->first('password'))
                <ul class="errors">
                    @foreach ($errors->get('password') as $message)
                    <li>{{ $message }}</li>
                    @endforeach
                </ul>
                @endif
            </div> 
            <div class="container-login-form-btn">                
                {{ html()->submit('Log In')->class(['login-form-btn']) }}
            </div>
        {{ html()->form()->close() }}   
    </div>
</div>
@endsection