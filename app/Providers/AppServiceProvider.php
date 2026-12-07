<?php

namespace App\Providers;

use App\Models\Event;
use App\Models\Team;
use App\Models\VolunteerApplication;
use App\Policies\EventPolicy;
use App\Policies\TeamPolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
    }

    public function boot(): void
    {
        Gate::policy(Team::class, TeamPolicy::class);
        Gate::policy(Event::class, EventPolicy::class);

        // Данные для шапки сайта: считаются один раз на запрос, а не в каждом месте шаблона.
        View::composer('layouts.app', function ($view) {
            $user = auth()->user();
            $header = [
                'user' => $user,
                'isAdmin' => false,
                'teamId' => null,
                'isCaptain' => false,
                'unread' => 0,
                'pendingApplications' => 0,
                'initials' => '',
            ];

            if ($user) {
                try {
                $membership = $user->activeMembership()->first();
                $words = preg_split('/\s+/u', trim($user->name)) ?: [];
                $initials = '';
                foreach (array_slice($words, 0, 2) as $word) {
                    $initials .= mb_strtoupper(mb_substr($word, 0, 1));
                }

                $header = array_merge($header, [
                    'isAdmin' => $user->isAdmin(),
                    'teamId' => $membership?->team_id,
                    'isCaptain' => (bool) $membership?->is_captain,
                    'unread' => $user->unreadNotifications()->count(),
                    'pendingApplications' => $user->isAdmin()
                        ? VolunteerApplication::where('status', 'pending')->count()
                        : 0,
                    'initials' => $initials ?: 'EC',
                ]);
                } catch (\Throwable $e) {
                    // Страница ошибки должна отрисоваться даже при недоступной БД.
                }
            }

            $view->with('header', $header);
        });
    }
}
