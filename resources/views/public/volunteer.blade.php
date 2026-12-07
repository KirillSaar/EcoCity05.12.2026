@extends('layouts.app')
@section('title', 'Как стать волонтёром — EcoCity')
@section('description', 'Пять шагов, чтобы стать волонтёром EcoCity, и форма предварительной заявки на вступление в сообщество.')
@section('own_errors', '1')
@section('content')
@php
    $attr = fn (string $name) => $errors->has($name) ? 'aria-invalid=true aria-describedby='.$name.'-error' : '';
@endphp
<section class="page-hero">
    <div class="wrap">
        <span class="eyebrow">Присоединяйтесь</span>
        <h1>Как стать волонтёром</h1>
        <p>Вступить в сообщество EcoCity просто — достаточно пяти шагов.</p>
    </div>
</section>
<section class="section">
    <div class="wrap">
        <h2 class="visually-hidden">Инструкция для волонтёров</h2>
        <ol class="steps">
            <li>Ознакомьтесь с деятельностью EcoCity и нашими направлениями.</li>
            <li>Подайте предварительную заявку на вступление в сообщество волонтёров (или сразу <a href="{{ route('register') }}">зарегистрируйтесь</a>).</li>
            <li>Создайте команду или присоединитесь к существующей.</li>
            <li>Выберите подходящее экологическое мероприятие.</li>
            <li>Примите участие в мероприятии в составе команды.</li>
        </ol>

        @auth
            <div class="notice">Вы уже участник сообщества EcoCity. <a href="{{ route('teams.index') }}">Перейти к командам</a></div>
        @else
            <div class="form-card volunteer-form">
                <h2>Предварительная заявка волонтёра</h2>
                <p>Поля, отмеченные <span aria-hidden="true">*</span><span class="visually-hidden">звёздочкой</span>, обязательны.</p>
                @if($errors->any())
                    <div class="errors" role="alert">
                        Исправьте ошибки в отмеченных полях.
                        @if(session('login_hint')) <a href="{{ route('login') }}">Перейти на страницу входа</a>@endif
                    </div>
                @endif
                <form method="post" action="{{ route('volunteer.submit') }}" novalidate>
                    @csrf
                    <div class="form-row">
                        <div>
                            <label for="full_name">Имя и фамилия *</label>
                            <input id="full_name" name="full_name" value="{{ old('full_name') }}" required minlength="2" maxlength="100" placeholder="Айгерим Садыкова" autocomplete="name" {{ $attr('full_name') }}>
                            @include('partials.field-error', ['name' => 'full_name'])
                        </div>
                        <div>
                            <label for="v-email">Электронная почта *</label>
                            <input id="v-email" type="email" name="email" value="{{ old('email') }}" required autocomplete="email" {{ $attr('email') }}>
                            @include('partials.field-error', ['name' => 'email'])
                            @if(session('login_hint'))<a class="field-link" href="{{ route('login') }}">Войти в аккаунт</a>@endif
                        </div>
                    </div>
                    <label for="v-phone">Номер телефона *</label>
                    <input id="v-phone" type="tel" name="phone" value="{{ old('phone') }}" required placeholder="+7 (701) 123-45-67" autocomplete="tel" {{ $attr('phone') }}>
                    @include('partials.field-error', ['name' => 'phone'])

                    <fieldset @error('participation_format') aria-describedby="participation_format-error" @enderror>
                        <legend>Формат участия *</legend>
                        <label class="choice"><input type="radio" name="participation_format" value="individual" required @checked(old('participation_format', 'individual') === 'individual')> Индивидуальное участие</label>
                        <label class="choice"><input type="radio" name="participation_format" value="team" @checked(old('participation_format') === 'team')> Участие в составе команды</label>
                        @include('partials.field-error', ['name' => 'participation_format'])
                    </fieldset>

                    <label for="team_name">Название команды</label>
                    <input id="team_name" name="team_name" value="{{ old('team_name') }}" maxlength="100" {{ $attr('team_name') }}>
                    <span class="hint">Обязательно, если выбран формат «Участие в составе команды»</span>
                    @include('partials.field-error', ['name' => 'team_name'])

                    <label for="direction_id">Предпочтительное направление *</label>
                    <select id="direction_id" name="direction_id" required {{ $attr('direction_id') }}>
                        <option value="">Выберите направление</option>
                        @foreach($directions as $d)
                            <option value="{{ $d->id }}" @selected((string) old('direction_id') === (string) $d->id)>{{ $d->name }}</option>
                        @endforeach
                    </select>
                    @include('partials.field-error', ['name' => 'direction_id'])

                    <fieldset @error('preferred_times') aria-describedby="preferred_times-error" @enderror>
                        <legend>Удобное время для участия *</legend>
                        @foreach(['weekday_morning' => 'Будние дни утром', 'weekday_evening' => 'Будние дни вечером', 'weekend' => 'Выходные дни'] as $v => $label)
                            <label class="choice"><input type="checkbox" name="preferred_times[]" value="{{ $v }}" @checked(in_array($v, old('preferred_times', []), true))> {{ $label }}</label>
                        @endforeach
                        @include('partials.field-error', ['name' => 'preferred_times'])
                    </fieldset>

                    <label for="comment">Комментарий</label>
                    <textarea id="comment" name="comment" rows="4" maxlength="1000" {{ $attr('comment') }}>{{ old('comment') }}</textarea>
                    <span class="hint">Не более 1000 символов</span>
                    @include('partials.field-error', ['name' => 'comment'])

                    <div class="honeypot" aria-hidden="true">
                        <label for="website">Ваш сайт</label>
                        <input id="website" name="website" tabindex="-1" autocomplete="off">
                    </div>

                    <label class="choice"><input type="checkbox" name="consent" value="1" required @checked(old('consent')) {{ $attr('consent') }}> Я согласен(на) на обработку персональных данных *</label>
                    @include('partials.field-error', ['name' => 'consent'])

                    <button class="btn" type="submit">Отправить заявку</button>
                </form>
                <p class="muted">Это предварительная заявка. После рассмотрения администратор EcoCity отправит вам письмо с данными для входа.</p>
            </div>
        @endauth
    </div>
</section>
@endsection
