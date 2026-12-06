@extends('layouts.app')
@section('title',$event->title.' — EcoCity')
@section('description',Str::limit(strip_tags($event->description),160,'…'))
@section('content')
<section class="page-hero"><div class="wrap"><span class="eyebrow">{{ $event->direction->name }}</span><h1>{{ $event->title }}</h1><p>{{ $event->starts_at->timezone('Asia/Almaty')->format('d.m.Y H:i') }} · {{ $event->address }}</p></div></section>
<section class="section"><div class="wrap split"><div>
<img class="rounded-img" src="{{ $event->image_full?asset('storage/'.$event->image_full):asset($event->direction->image ?? 'images/event-park.jpg') }}" alt="{{ $event->direction->name }} — {{ $event->title }}">
<h2>О мероприятии</h2><p class="long-text">{{ $event->description }}</p>
@if($event->cancel_reason)<div class="notice">Причина отмены: {{ $event->cancel_reason }}</div>@endif
<h2>Команды с подтверждённой регистрацией</h2>
@forelse($event->registrations->where('status','confirmed') as $reg)<p>{{ $reg->team->name }} — {{ $reg->participants->count() }} участников</p>@empty<p>Подтверждённых команд пока нет.</p>@endforelse
</div><aside class="form-card"><h2>Информация</h2>
<p><b>Статус:</b> {{ \App\Enums\EventStatus::from($event->status)->label() }}</p>
<p><b>Начало:</b> {{ $event->starts_at->timezone('Asia/Almaty')->format('d.m.Y H:i') }}</p><p><b>Окончание:</b> {{ $event->ends_at->timezone('Asia/Almaty')->format('d.m.Y H:i') }}</p><p><b>Продолжительность:</b> {{ $event->starts_at->diffInHours($event->ends_at) }} ч.</p>
<p><b>Место:</b> {{ $event->address }}</p>
@php($occupied=$event->registrations->where('status','confirmed')->sum(fn($r)=>$r->participants->count()))
<p><b>Занято:</b> {{ $occupied }} / {{ $event->capacity }}</p><p><b>Свободно:</b> {{ max(0,$event->capacity-$occupied) }}</p>
<p><b>Команд в листе ожидания:</b> {{ $event->registrations->where('status','waitlist')->count() }}</p>
<p><b>Регистрация:</b> {{ $event->registration_starts_at->timezone('Asia/Almaty')->format('d.m.Y H:i') }} — {{ $event->registration_ends_at->timezone('Asia/Almaty')->format('d.m.Y H:i') }}</p>
@guest<a class="btn" href="{{ route('login',['redirect'=>url()->current()]) }}">Войдите, чтобы участвовать</a>
@else
<p>Участие возможно только в составе команды.</p>
@php($membership=auth()->user()->memberships()->with('team')->whereNull('left_at')->first())
@if($membership)
 @php($myReg=$event->registrations->where('team_id',$membership->team_id)->whereIn('status',['confirmed','waitlist'])->sortByDesc('registered_at')->first())
 @if($membership->is_captain)
  @if($myReg && in_array($myReg->status,['confirmed','waitlist']))
   <p>Ваша команда: {{ \App\Enums\RegistrationStatus::from($myReg->status)->label() }}@if($myReg->status==='waitlist') @php($queue=$event->registrations->where('status','waitlist')->sortBy('registered_at')->values()) · позиция {{ $queue->search(fn($item)=>$item->id===$myReg->id)+1 }}@endif</p>
   @if($event->status==='open' && now()->between($event->registration_starts_at,$event->registration_ends_at))<form method="post" action="{{ route('registrations.cancel',[$membership->team_id,$event]) }}">@csrf @method('DELETE')<button class="btn btn-light">Отменить регистрацию</button></form>@endif
  @elseif($event->status==='open' && now()->lt($event->registration_starts_at))
   <p>Регистрация начнётся {{ $event->registration_starts_at->timezone('Asia/Almaty')->format('d.m.Y H:i') }}</p>
  @elseif($event->status==='open' && now()->between($event->registration_starts_at,$event->registration_ends_at))
   <form method="post" action="{{ route('registrations.store',[$membership->team_id,$event]) }}">@csrf<button class="btn">Зарегистрировать команду</button></form>
   <form method="post" action="{{ route('registrations.waitlist',[$membership->team_id,$event]) }}">@csrf<button class="btn btn-light">Встать в лист ожидания</button></form>
  @endif
 @else
  <p>Ваша команда: {{ $membership->team->name }}.</p>
  @if($myReg && in_array($myReg->status,['confirmed','waitlist']))<p>Статус регистрации команды: {{ \App\Enums\RegistrationStatus::from($myReg->status)->label() }}.</p><p>{{ $myReg->participants->contains('user_id',auth()->id())?'Вы включены в снимок участников.':'Вы не входите в снимок участников этого мероприятия.' }}</p>@else<p>Ваша команда не зарегистрирована на это мероприятие.</p>@endif
 @endif
@else<a class="btn" href="/teams">Найти или создать команду</a>@endif
@if(auth()->user()->isAdmin())
 <p><a href="{{ route('events.edit',$event) }}">Редактировать мероприятие</a></p>
 @if($event->status==='draft')<form method="post" action="{{ route('events.destroy',$event) }}">@csrf @method('DELETE')<button class="btn btn-light">Удалить черновик</button></form>@endif
 <h3>Сменить статус</h3><form method="post" action="{{ route('events.status',$event) }}">@csrf @method('PATCH')<label>Новый статус<select name="status" required>@foreach(\App\Enums\EventStatus::cases() as $status)@php($allowed=\App\Enums\EventStatus::from($event->status)->allows($status))@if($status->value==='draft' && $event->registrations->isNotEmpty())@php($allowed=false)@endif @if($status->value==='open' && $event->registration_ends_at->isPast())@php($allowed=false)@endif @if($status->value==='open' && $event->starts_at->isPast())@php($allowed=false)@endif @if($status->value==='completed' && $event->ends_at->isFuture())@php($allowed=false)@endif @if($allowed)<option value="{{ $status->value }}">{{ $status->label() }}</option>@endif @endforeach</select></label><label>Комментарий / причина отмены<textarea name="comment" minlength="10" maxlength="2000"></textarea></label><button class="btn">Изменить статус</button></form>
 <h3>Все регистрации и состав</h3>@foreach($event->registrations as $adminReg)<article class="feature"><b>{{ $adminReg->team->name }} — {{ \App\Enums\RegistrationStatus::from($adminReg->status)->label() }}</b>@foreach($adminReg->participants as $participant)<p>{{ $participant->user->name }} @if(!is_null($participant->attended)) — {{ $participant->attended?'Присутствовал':'Отсутствовал' }} @endif</p>@endforeach @if(in_array($adminReg->status,['confirmed','waitlist']) && in_array($event->status,['open','closed']))<form method="post" action="{{ route('events.teams.remove',[$event,$adminReg->team]) }}">@csrf @method('DELETE')<label>Причина исключения <input name="reason" required minlength="5"></label><button>Исключить команду</button></form>@endif</article>@endforeach
 <h3>История статусов</h3>@foreach($event->statusHistories as $history)<p>{{ $history->created_at->timezone('Asia/Almaty')->format('d.m.Y H:i') }} — {{ $history->user?->name??'Система' }}: {{ $history->from_status??'Создано' }} → {{ $history->to_status }} {{ $history->comment }}</p>@endforeach
 @if($event->status==='completed')<h3>Отметка присутствия</h3><form method="post" action="{{ route('events.attendance',$event) }}">@csrf @foreach($event->registrations->where('status','confirmed') as $reg)<h4>{{ $reg->team->name }}</h4>@foreach($reg->participants as $p)<label><input type="checkbox" name="attended[]" value="{{ $p->user_id }}" @checked($p->attended)> {{ $p->user->name }}</label>@endforeach @endforeach<button>Сохранить присутствие</button></form>@endif
@endif
@endguest
</aside></div></section>
@endsection
