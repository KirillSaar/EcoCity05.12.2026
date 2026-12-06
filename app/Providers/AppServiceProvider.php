<?php
namespace App\Providers;
use Illuminate\Support\ServiceProvider; use Illuminate\Support\Facades\Gate; use App\Models\{Team,Event}; use App\Policies\{TeamPolicy,EventPolicy};
class AppServiceProvider extends ServiceProvider { public function register(): void {} public function boot(): void { Gate::policy(Team::class,TeamPolicy::class);Gate::policy(Event::class,EventPolicy::class); } }
