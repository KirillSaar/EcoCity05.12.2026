<?php
namespace App\Services;
use App\Enums\RegistrationStatus;
use App\Models\{Event,EventRegistration,Team,TeamMembership,RegistrationParticipant,User}; use App\Notifications\EcoCityNotice; use Illuminate\Support\Facades\DB; use Illuminate\Validation\ValidationException;
class EventRegistrationService {
 public function register(Team $team, Event $event, bool $waitlist=false): EventRegistration {
  return DB::transaction(function()use($team,$event,$waitlist){
   $event=Event::query()->lockForUpdate()->findOrFail($event->id); $team=Team::query()->lockForUpdate()->findOrFail($team->id);if($team->is_disbanded)abort(404);
   abort_unless($team->memberships()->where('user_id',auth()->id())->where('is_captain',true)->whereNull('left_at')->exists(),403);
   if($event->status!=='open'||now()->gt($event->registration_ends_at))throw ValidationException::withMessages(['registration'=>__('messages.registration_closed',['event'=>$event->title])]);if(now()->lt($event->registration_starts_at))throw ValidationException::withMessages(['registration'=>__('messages.registration_not_started',['event'=>$event->title,'datetime'=>$event->registration_starts_at->timezone('Asia/Almaty')->format('d.m.Y H:i')])]);
   $members=TeamMembership::where('team_id',$team->id)->whereNull('left_at')->get(); $size=$members->count();
   if($size<config('ecocity.min_team_size')) throw ValidationException::withMessages(['team'=>__('messages.team_too_small',['min'=>config('ecocity.min_team_size')])]);
   if(EventRegistration::where('event_id',$event->id)->where('team_id',$team->id)->whereIn('status',['confirmed','waitlist'])->exists()) throw ValidationException::withMessages(['registration'=>__('messages.already_registered',['team'=>$team->name])]);
   $overlap=EventRegistration::where('team_id',$team->id)->where('status','confirmed')->whereHas('event',fn($q)=>$q->whereIn('status',['open','closed'])->where('starts_at','<',$event->ends_at)->where('ends_at','>',$event->starts_at))->exists();
   if($overlap) throw ValidationException::withMessages(['registration'=>'Команда «'.$team->name.'» уже зарегистрирована на мероприятие, время проведения которого пересекается с выбранным.']);
   $occupied=RegistrationParticipant::whereHas('registration',fn($q)=>$q->where('event_id',$event->id)->where('status','confirmed'))->count(); $available=max(0,$event->capacity-$occupied);
   if($size>$available&&!$waitlist) throw ValidationException::withMessages(['registration'=>__('messages.insufficient_places',['required'=>$size,'available'=>$available])]);
   $reg=EventRegistration::create(['event_id'=>$event->id,'team_id'=>$team->id,'status'=>$size<=$available?RegistrationStatus::Confirmed->value:RegistrationStatus::Waitlist->value,'registered_at'=>now()]);
   foreach($members as $member) RegistrationParticipant::create(['event_registration_id'=>$reg->id,'user_id'=>$member->user_id]);
   $message=$reg->status===RegistrationStatus::Confirmed->value?'Регистрация команды «'.$team->name.'» на мероприятие «'.$event->title.'» подтверждена.':'Команда «'.$team->name.'» добавлена в лист ожидания мероприятия «'.$event->title.'».';foreach($members as $member)$member->user->notify(new EcoCityNotice($message,route('events.show',$event)));
   app(AuditLogger::class)->record('registration.created','event_registration',$reg->id,[],['event_id'=>$event->id,'team_id'=>$team->id,'status'=>$reg->status]);
   return $reg;
  });
 }
 public function promoteWaitlist(Event $event): int {
  return DB::transaction(function()use($event){$event=Event::lockForUpdate()->findOrFail($event->id);$promoted=0;if($event->status!=='open'||now()->gt($event->registration_ends_at)){$waiting=EventRegistration::with('team.activeMemberships.user')->where('event_id',$event->id)->where('status','waitlist')->get();foreach($waiting as $reg){$reg->update(['status'=>RegistrationStatus::Expired->value]);app(AuditLogger::class)->record('registration.waitlist_expired','event_registration',$reg->id,['status'=>RegistrationStatus::Waitlist->value],['status'=>RegistrationStatus::Expired->value]);$captain=$reg->team->activeMemberships->firstWhere('is_captain',true);$captain?->user?->notify(new EcoCityNotice('Лист ожидания на мероприятие «'.$event->title.'» закрыт. Регистрация команды не подтверждена.',route('events.show',$event)));}return 0;}
   $occupied=RegistrationParticipant::whereHas('registration',fn($q)=>$q->where('event_id',$event->id)->where('status','confirmed'))->count(); $available=max(0,$event->capacity-$occupied);
   $queue=EventRegistration::with(['team.memberships.user','participants'])->where('event_id',$event->id)->where('status','waitlist')->orderBy('registered_at')->orderBy('id')->lockForUpdate()->get();
   foreach($queue as $reg){$members=$reg->team->memberships->whereNull('left_at');$size=$members->count();if($size<config('ecocity.min_team_size')||$size>$available)continue;
    $overlap=EventRegistration::where('team_id',$reg->team_id)->where('status','confirmed')->where('id','!=',$reg->id)->whereHas('event',fn($q)=>$q->whereIn('status',['open','closed'])->where('starts_at','<',$event->ends_at)->where('ends_at','>',$event->starts_at))->exists();if($overlap)continue;
    $reg->update(['status'=>RegistrationStatus::Confirmed->value]);app(AuditLogger::class)->record('registration.waitlist_promoted','event_registration',$reg->id,['status'=>RegistrationStatus::Waitlist->value],['status'=>RegistrationStatus::Confirmed->value]);$reg->participants()->delete();foreach($members as $m){$reg->participants()->create(['user_id'=>$m->user_id]);$m->user->notify(new EcoCityNotice('Команда «'.$reg->team->name.'» переведена из листа ожидания в подтверждённые регистрации.',route('events.show',$event)));}$available-=$size;$promoted++;
   } return $promoted;
  });
 }
}
