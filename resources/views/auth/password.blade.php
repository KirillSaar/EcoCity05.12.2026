@extends('layouts.app')
@section('title', 'Смена пароля — EcoCity')
@section('description', 'Смена пароля учётной записи EcoCity.')
@section('own_errors', '1')
@section('content')
<section class="section">
    <div class="wrap narrow">
        <h1>Смена пароля</h1>
        @if(auth()->user()->must_change_password)
            <div class="notice notice-warn" role="status">Вы вошли с временным паролем. Чтобы продолжить работу, задайте новый пароль.</div>
        @endif
        <form method="post" action="{{ route('profile.password.update') }}" class="form-card" novalidate>
            @csrf @method('PUT')
            <label for="current_password">Текущий пароль</label>
            <input id="current_password" type="password" name="current_password" required autocomplete="current-password" @error('current_password') aria-invalid="true" aria-describedby="current_password-error" @enderror>
            @include('partials.field-error', ['name' => 'current_password'])
            <label for="password">Новый пароль</label>
            <input id="password" type="password" name="password" required minlength="8" autocomplete="new-password" @error('password') aria-invalid="true" aria-describedby="password-error" @enderror>
            <span class="hint">Не менее 8 символов, минимум одна буква и одна цифра. После смены все другие сессии будут завершены.</span>
            @include('partials.field-error', ['name' => 'password'])
            <label for="password_confirmation">Повторите новый пароль</label>
            <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password">
            <button class="btn btn-block" type="submit">Изменить пароль</button>
        </form>
    </div>
</section>
@endsection
