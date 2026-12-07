@extends('layouts.app')
@section('title', $code.' — '.$heading.' — EcoCity')
@section('description', $heading)
@section('content')
<section class="section error-page">
    <div class="wrap narrow center">
        <div class="error-code" aria-hidden="true">{{ $code }}</div>
        <h1>{{ $heading }}</h1>
        <p>{{ $text }}</p>
        <div class="actions actions-center">
            <a class="btn" href="{{ route('home') }}">На главную</a>
            <a class="btn btn-light" href="{{ route('events.index') }}">К мероприятиям</a>
        </div>
    </div>
</section>
@endsection
