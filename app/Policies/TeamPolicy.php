<?php
namespace App\Policies;
use App\Models\{Team,User};
class TeamPolicy {
 public function view(User $user,Team $team): bool{return $user->isAdmin()||!$team->is_disbanded;}
 public function create(User $user): bool{return !$user->isAdmin()&&!$user->memberships()->whereNull('left_at')->exists();}
 public function update(User $user,Team $team): bool{return !$user->isAdmin()&&$team->memberships()->where('user_id',$user->id)->where('is_captain',true)->whereNull('left_at')->exists();}
 public function manage(User $user,Team $team): bool{return $this->update($user,$team);}
 public function join(User $user,Team $team): bool{return !$user->isAdmin()&&!$team->is_disbanded&&!$user->memberships()->whereNull('left_at')->exists();}
}
