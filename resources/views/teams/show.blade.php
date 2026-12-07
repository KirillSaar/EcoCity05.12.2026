@extends('layouts.app')
@section('title', $team->name.' — команда EcoCity')
@section('description', 'Команда «'.$team->name.'» платформы EcoCity: участники, капитан и регистрации на экологические мероприятия.')
@section('content')
@php
    $me = auth()->user();
    $tz = 'Asia/Almaty';
    $captain = $team->activeMemberships->firstWhere('is_captain', true);
    $myMembership = $team->activeMemberships->firstWhere('user_id', $me->id);
    $isCaptain = $captain && $captain->user_id === $me->id;
    $hasTeam = $me->activeMembership()->exists();
    $registrations = $me->isAdmin()
        ? $team->registrations->sortByDesc('registered_at')
        : $team->registrations->whereIn('status', ['confirmed', 'waitlist'])->sortBy(fn ($r) => $r->event->starts_at);
@endphp
<section class="page-hero">
    <div class="wrap">
        <span class="eyebrow">Команда @if($team->is_disbanded)· расформирована@endif</span>
        <h1>{{ $team->name }}</h1>
        @if($team->description)<p class="long-text">{{ $team->description }}</p>@endif
        <p>Капитан: <b>{{ $captain?->user?->name ?? '—' }}</b> · Участников: <b>{{ $team->activeMemberships->count() }}</b> из {{ config('ecocity.max_team_size') }}</p>
        @if($isCaptain)<p><a class="btn btn-light" href="{{ route('teams.edit', $team) }}">Редактировать команду</a></p>@endif
    </div>
</section>

<section class="section">
    <div class="wrap">
        {{-- Блок для пользователя без команды --}}
        @if(! $me->isAdmin() && ! $hasTeam && ! $team->is_disbanded)
            <div class="card">
                @if($mine?->status === 'pending')
                    <p>Ваша заявка в эту команду находится на рассмотрении (подана {{ $mine->created_at->timezone($tz)->format('d.m.Y H:i') }}).</p>
                    <form method="post" action="{{ route('teams.withdraw', $team) }}">@csrf @method('DELETE')
                        <button class="btn btn-light" type="submit">Отозвать заявку</button>
                    </form>
                @else
                    <p>Хотите участвовать в мероприятиях вместе с этой командой?</p>
                    <form method="post" action="{{ route('teams.join', $team) }}">@csrf
                        <button class="btn" type="submit">Подать заявку</button>
                    </form>
                @endif
            </div>
        @endif

        <h2>Участники</h2>
        <div class="team-grid">
            @foreach($team->activeMemberships as $membership)
                <article class="feature">
                    <b>{{ $membership->user->name }}</b>
                    @if($membership->is_captain)<span class="tag">Капитан</span>@endif
                    <p>В команде с {{ $membership->joined_at?->timezone($tz)->format('d.m.Y') }}</p>
                    @if($isCaptain && ! $membership->is_captain)
                        <form method="post" action="{{ route('teams.members.remove', [$team, $membership->user]) }}" data-confirm="Исключить участника из команды?">@csrf @method('DELETE')
                            <button type="submit">Исключить</button>
                        </form>
                    @endif
                </article>
            @endforeach
        </div>

        <h2>Регистрации на мероприятия</h2>
        @forelse($registrations as $reg)
            <p><a href="{{ route('events.show', $reg->event) }}">{{ $reg->event->title }}</a>
                — {{ $reg->event->starts_at->timezone($tz)->format('d.m.Y H:i') }}
                — <span class="status">{{ \App\Enums\RegistrationStatus::from($reg->status)->label() }}</span>
                @if($me->isAdmin() && $reg->cancel_reason) <span class="muted">({{ $reg->cancel_reason }})</span>@endif
            </p>
        @empty
            <p class="muted">Пока нет регистраций.</p>
        @endforelse

        @if($isCaptain)
            <h2>Управление командой</h2>

            <h3>Заявки на вступление</h3>
            @forelse($pending as $application)
                <div class="card">
                    <b>{{ $application->user->name }}</b> <span class="muted">— подана {{ $application->created_at->timezone($tz)->format('d.m.Y H:i') }}</span>
                    <form method="post" action="{{ route('teams.applications.decide', [$team, $application]) }}">@csrf @method('PATCH')
                        <label for="comment-{{ $application->id }}">Комментарий (необязательно)</label>
                        <input id="comment-{{ $application->id }}" name="comment" maxlength="500">
                        <div class="actions">
                            <button class="btn" name="decision" value="approve" type="submit">Одобрить</button>
                            <button class="btn btn-light" name="decision" value="reject" type="submit">Отклонить</button>
                        </div>
                    </form>
                </div>
            @empty
                <p class="muted">Нет заявок на рассмотрении.</p>
            @endforelse

            <h3>Приглашения</h3>
            @if(session('new_invite_url'))
                <div class="notice" role="status">Ссылка показывается только один раз, скопируйте её сейчас:<br>
                    <a href="{{ session('new_invite_url') }}">{{ session('new_invite_url') }}</a></div>
            @endif
            <form method="post" action="{{ route('teams.invite.create', $team) }}">@csrf
                <button type="submit">Создать ссылку-приглашение</button>
            </form>
            <div class="table-wrap">
                <table>
                    <thead><tr><th>Создано</th><th>Действует до</th><th>Использования</th><th>Статус</th><th><span class="visually-hidden">Действия</span></th></tr></thead>
                    <tbody>
                    @forelse($team->invites->sortByDesc('created_at') as $invite)
                        @php
                            $inviteStatus = $invite->revoked_at ? 'Отозвано'
                                : ($invite->expires_at->isPast() ? 'Истекло'
                                : ($invite->uses >= $invite->max_uses ? 'Исчерпано' : 'Активно'));
                        @endphp
                        <tr>
                            <td>{{ $invite->created_at->timezone($tz)->format('d.m.Y H:i') }}</td>
                            <td>{{ $invite->expires_at->timezone($tz)->format('d.m.Y H:i') }}</td>
                            <td>{{ $invite->uses }} / {{ $invite->max_uses }}</td>
                            <td>{{ $inviteStatus }}</td>
                            <td>
                                @if($inviteStatus === 'Активно')
                                    <form method="post" action="{{ route('teams.invite.revoke', [$team, $invite]) }}">@csrf @method('DELETE')
                                        <button type="submit">Отозвать</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5">Приглашений пока нет.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>

            @php $others = $team->activeMemberships->where('is_captain', false); @endphp
            @if($others->isNotEmpty())
                <h3>Передать права капитана</h3>
                <form method="post" action="{{ route('teams.captain', $team) }}" class="form-card narrow">@csrf
                    <label for="new-captain">Новый капитан</label>
                    <select id="new-captain" name="user_id" required>
                        @foreach($others as $m)<option value="{{ $m->user_id }}">{{ $m->user->name }}</option>@endforeach
                    </select>
                    <label for="captain-password">Ваш текущий пароль</label>
                    <input id="captain-password" type="password" name="password" required autocomplete="current-password">
                    <button type="submit">Передать права</button>
                </form>
            @endif
        @endif

        @if($me->isAdmin())
            <h2>История членства</h2>
            <div class="table-wrap">
                <table>
                    <thead><tr><th>Участник</th><th>Вступил</th><th>Вышел</th><th>Причина</th></tr></thead>
                    <tbody>
                    @foreach($team->memberships->sortBy('joined_at') as $history)
                        <tr>
                            <td>{{ $history->user->name }} @if($history->is_captain && ! $history->left_at)<span class="tag">Капитан</span>@endif</td>
                            <td>{{ $history->joined_at?->timezone($tz)->format('d.m.Y H:i') }}</td>
                            <td>{{ $history->left_at?->timezone($tz)->format('d.m.Y H:i') ?? 'состоит' }}</td>
                            <td>{{ $history->leave_reason ?? '—' }}</td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        @endif

        @if($myMembership)
            <form method="post" action="{{ route('teams.leave', $team) }}" data-confirm="Покинуть команду?" class="leave-form">@csrf
                <button type="submit" class="btn btn-light">Покинуть команду</button>
            </form>
        @endif
    </div>
</section>
@endsection
