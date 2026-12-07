@extends('layouts.app')
@section('title', 'Заявка принята — EcoCity')
@section('description', 'Спасибо! Ваша заявка волонтёра EcoCity принята.')
@section('content')
<section class="section">
    <div class="wrap narrow center">
        <div class="success-mark" aria-hidden="true">✓</div>
        <h1>Спасибо за заявку!</h1>
        <p>Ваша предварительная заявка принята@if($id). Номер заявки: <b>№{{ $id }}</b>@endif.
            После рассмотрения на указанную почту придёт письмо.</p>
        <div class="actions actions-center">
            <a class="btn" href="{{ route('home') }}">На главную</a>
            <a class="btn btn-light" href="{{ route('events.index') }}">Посмотреть мероприятия</a>
        </div>
    </div>
</section>
@endsection
