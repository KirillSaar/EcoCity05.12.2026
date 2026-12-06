<?php
namespace App\Http\Middleware;
use Closure; use Illuminate\Http\Request; use Illuminate\Support\Facades\Auth;
class EnsureAccountActive { public function handle(Request $request, Closure $next) { if(Auth::check() && Auth::user()->is_blocked){Auth::logout();$request->session()->invalidate();$request->session()->regenerateToken();return redirect('/login')->withErrors(['email'=>'Ваша учётная запись заблокирована. Обратитесь к администратору.']);} if(Auth::check() && Auth::user()->must_change_password && !$request->routeIs('profile.password.edit','profile.password.update','logout')) return redirect()->route('profile.password.edit'); return $next($request); } }
