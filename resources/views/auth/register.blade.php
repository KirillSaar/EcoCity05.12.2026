@extends('layouts.app')
@section('title', 'Регистрация — EcoCity')
@section('description', 'Создайте аккаунт EcoCity, чтобы вступить в команду и участвовать в экологических мероприятиях.')
@section('own_errors', '1')
@section('content')
@php
    $field = function (string $name) use ($errors) {
        return $errors->has($name) ? 'aria-invalid=true aria-describedby='.$name.'-error' : '';
    };
@endphp
<section class="section auth-section">
    <div class="wrap auth-grid">
        <div class="auth-aside">
            <span class="eyebrow">Присоединяйтесь</span>
            <h1>Создать аккаунт</h1>
            <p>После регистрации вы сможете создать свою команду или вступить в существующую и записываться на мероприятия.</p>
            <ul class="check-list">
                <li>Участие только в составе команды</li>
                <li>Уведомления о мероприятиях</li>
                <li>История вашего участия</li>
            </ul>
        </div>
        <form class="form-card" method="post" action="{{ route('register.store') }}" novalidate>
            @csrf
            <h2>Регистрация</h2>
            @if($errors->any())<div class="errors" role="alert">Исправьте ошибки в отмеченных полях.</div>@endif

            <label for="name">Имя</label>
            <input id="name" name="name" value="{{ old('name') }}" required minlength="2" maxlength="100" autocomplete="name" {{ $field('name') }}>
            @include('partials.field-error', ['name' => 'name'])

            <label for="phone">Номер телефона</label>
            <input id="phone" type="tel" name="phone" value="{{ old('phone') }}" required placeholder="+7 (701) 123-45-67" autocomplete="tel" {{ $field('phone') }}>
            <span class="hint">Любой формат: +7 (701) 123-45-67, 87011234567, +77011234567</span>
            @include('partials.field-error', ['name' => 'phone'])

            <label for="email">Электронная почта</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="email" {{ $field('email') }}>
            @include('partials.field-error', ['name' => 'email'])

            <label for="password">Пароль</label>
            <input id="password" type="password" name="password" required minlength="8" autocomplete="new-password" {{ $field('password') }}>
            <span class="hint">Не менее 8 символов, минимум одна буква и одна цифра</span>
            @include('partials.field-error', ['name' => 'password'])

            <label for="password_confirmation">Подтверждение пароля</label>
            <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password">

            <button class="btn btn-block" type="submit">Зарегистрироваться</button>
            <p class="form-foot">Уже есть аккаунт? <a href="{{ route('login') }}">Войти</a></p>
        </form>
    </div>
</section>
@endsection
