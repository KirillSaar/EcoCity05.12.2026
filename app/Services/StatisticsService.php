<?php
namespace App\Services;
use Illuminate\Support\Facades\Cache; use App\Models\User; use App\Models\Team; use App\Models\Event; use App\Models\RegistrationParticipant;
class StatisticsService { public function get(): array { return Cache::remember('ecocity.statistics',now()->addMinutes(config('ecocity.stats_cache_minutes')),fn()=>['volunteers'=>User::where('role','user')->where('is_blocked',false)->count(),'teams'=>Team::where('is_disbanded',false)->count(),'events'=>Event::where('status','completed')->count(),'attendances'=>RegistrationParticipant::where('attended',true)->whereHas('registration.event',fn($q)=>$q->where('status','completed'))->count()]); } public function clear(): void { Cache::forget('ecocity.statistics'); } }
