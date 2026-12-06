<?php
namespace App\Policies;
use App\Models\{Event,User};
class EventPolicy {
 public function view(?User $user,Event $event): bool{return $event->status!=='draft'||$user?->isAdmin()===true;}
 public function create(User $user): bool{return $user->isAdmin();}
 public function update(User $user,Event $event): bool{return $user->isAdmin();}
 public function changeStatus(User $user,Event $event): bool{return $user->isAdmin();}
 public function delete(User $user,Event $event): bool{return $user->isAdmin()&&$event->status==='draft';}
}
