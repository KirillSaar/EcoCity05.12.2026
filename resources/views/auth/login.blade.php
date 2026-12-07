@extends('layouts.app')
@section('title', 'Вход — EcoCity')
@section('description', 'Вход в личный кабинет волонтёра EcoCity.')
@section('own_errors', '1')
@section('content')
<section class="section auth-section">
    <div class="wrap auth-grid">
        <div class="auth-aside">
            <span class="eyebrow">Личный кабинет</span>
            <h1>Вход в EcoCity</h1>
            <p>Войдите, чтобы управлять командой, регистрироваться на мероприятия и получать уведомления.</p>
            <img class="rounded-img" src="{{ asset('images/volunteer.jpg') }}" alt="Волонтёры EcoCity на уборке">
        </div>
        <form class="form-card" method="post" action="{{ route('login.authenticate') }}" novalidate>
            @csrf
            <h2>Вход</h2>
            @if($errors->any())<div class="errors" role="alert">Проверьте введённые данные.</div>@endif
            <label for="email">Электронная почта</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="email"
                   @error('email') aria-invalid="true" aria-describedby="email-error" @enderror>
            @include('partials.field-error', ['name' => 'email'])

            <label for="password">Пароль</label>
            <input id="password" type="password" name="password" required autocomplete="current-password"
                   @error('password') aria-invalid="true" aria-describedby="password-error" @enderror>
            @include('partials.field-error', ['name' => 'password'])

            <label class="choice"><input type="checkbox" name="remember" value="1" @checked(old('remember'))> Запомнить меня</label>
            <button class="btn btn-block" type="submit">Войти</button>
            <p class="form-foot">Нет аккаунта? <a href="{{ route('register') }}">Зарегистрироваться</a></p>
        </form>
    </div>
</section>
@endsection
