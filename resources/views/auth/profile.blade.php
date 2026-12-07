@extends('layouts.app')
@section('title', 'Профиль — EcoCity')
@section('description', 'Личный профиль участника EcoCity.')
@section('content')
@php
    $phones = app(\App\Services\PhoneNormalizer::class);
    $times = ['weekday_morning' => 'Будние дни утром', 'weekday_evening' => 'Будние дни вечером', 'weekend' => 'Выходные дни'];
    $words = preg_split('/\s+/u', trim($user->name)) ?: [];
    $initials = collect(array_slice($words, 0, 2))->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))->implode('');
@endphp
<section class="page-hero">
    <div class="wrap profile-hero">
        <span class="avatar avatar-xl" aria-hidden="true">{{ $initials ?: 'EC' }}</span>
        <div>
            <span class="eyebrow">{{ $user->isAdmin() ? 'Администратор' : 'Личный кабинет' }}</span>
            <h1>{{ $user->name }}</h1>
            <p>На платформе с {{ $user->created_at->timezone('Asia/Almaty')->format('d.m.Y H:i') }}</p>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap profile-grid">
        <div>
            <div class="card info-card">
                <h2>Мои данные</h2>
                <dl class="info-list">
                    <dt>Имя</dt><dd>{{ $user->name }}</dd>
                    <dt>Телефон</dt><dd>{{ $phones->format($user->phone) }}</dd>
                    <dt>Электронная почта</dt><dd>{{ $user->email }}</dd>
                    <dt>Дата регистрации</dt><dd>{{ $user->created_at->timezone('Asia/Almaty')->format('d.m.Y H:i') }}</dd>
                    @unless($user->isAdmin())
                        <dt>Текущая команда</dt>
                        <dd>
                            @if($membership)
                                <a href="{{ route('teams.show', $membership->team) }}">{{ $membership->team->name }}</a>
                                @if($membership->is_captain)<span class="tag">Капитан</span>@endif
                            @else
                                Нет команды — <a href="{{ route('teams.index') }}">найти команду</a>
                            @endif
                        </dd>
                    @endunless
                    @if($preferences)
                        <dt>Предпочтительное направление</dt><dd>{{ $preferences->direction?->name ?? '—' }}</dd>
                        <dt>Удобное время</dt><dd>{{ collect($preferences->preferred_times ?? [])->map(fn ($t) => $times[$t] ?? $t)->implode(', ') }}</dd>
                    @endif
                </dl>
            </div>

            @unless($user->isAdmin())
                <h2>Мои предстоящие мероприятия</h2>
                @forelse($upcoming as $p)
                    <article class="card list-card">
                        <b><a href="{{ route('events.show', $p->registration->event) }}">{{ $p->registration->event->title }}</a></b>
                        <p>{{ $p->registration->event->starts_at->timezone('Asia/Almaty')->format('d.m.Y H:i') }} · {{ $p->registration->event->address }}</p>
                    </article>
                @empty
                    <p class="muted">Нет предстоящих подтверждённых регистраций.</p>
                @endforelse

                <h2>История участия</h2>
                @forelse($history as $p)
                    <article class="card list-card">
                        <b><a href="{{ route('events.show', $p->registration->event) }}">{{ $p->registration->event->title }}</a></b>
                        <p>{{ $p->registration->event->starts_at->timezone('Asia/Almaty')->format('d.m.Y H:i') }}
                            · <span class="status {{ $p->attended ? 'status-ok' : 'status-muted' }}">{{ is_null($p->attended) ? 'Не отмечено' : ($p->attended ? 'Присутствовал' : 'Отсутствовал') }}</span></p>
                    </article>
                @empty
                    <p class="muted">Завершённых мероприятий в истории пока нет.</p>
                @endforelse
            @endunless
        </div>

        <div>
            <form method="post" action="{{ route('profile.update') }}" class="form-card" novalidate>
                @csrf @method('PUT')
                <h2>Редактирование данных</h2>
                <label for="p-name">Имя</label>
                <input id="p-name" name="name" value="{{ old('name', $user->name) }}" required minlength="2" maxlength="100" @error('name') aria-invalid="true" aria-describedby="name-error" @enderror>
                @include('partials.field-error', ['name' => 'name'])
                <label for="p-email">Электронная почта</label>
                <input id="p-email" type="email" name="email" value="{{ old('email', $user->email) }}" required @error('email') aria-invalid="true" aria-describedby="email-error" @enderror>
                @include('partials.field-error', ['name' => 'email'])
                <label for="p-phone">Телефон</label>
                <input id="p-phone" type="tel" name="phone" value="{{ old('phone', $phones->format($user->phone)) }}" required @error('phone') aria-invalid="true" aria-describedby="phone-error" @enderror>
                @include('partials.field-error', ['name' => 'phone'])
                <button class="btn btn-block" type="submit">Сохранить профиль</button>
                <p class="form-foot"><a href="{{ route('profile.password.edit') }}">Сменить пароль →</a></p>
            </form>
        </div>
    </div>
</section>
@endsection
