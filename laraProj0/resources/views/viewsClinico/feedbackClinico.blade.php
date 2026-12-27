@extends('layouts.clinico')

@section('title', 'Feedback')

@section('content')
<div class="static">
<div class="static-user-container">
    <p>{{ $message }}</p>
    <form action="{{ route('clinico') }}" method="GET">
        <div class="button">
        <input type="submit" value="Home Clinico">
        </div>
    </form>
    </div>
</div>
@endsection