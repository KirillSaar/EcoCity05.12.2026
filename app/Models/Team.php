<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model; use Illuminate\Database\Eloquent\Relations\HasMany;
class Team extends Model { protected $fillable=['name','normalized_name','description','is_disbanded']; protected function casts(): array { return ['is_disbanded'=>'boolean']; } public function memberships(): HasMany { return $this->hasMany(TeamMembership::class); } public function activeMemberships(): HasMany { return $this->hasMany(TeamMembership::class)->whereNull('left_at'); } public function registrations(): HasMany { return $this->hasMany(EventRegistration::class); } public function joinApplications(): HasMany { return $this->hasMany(TeamJoinApplication::class); } public function invites(): HasMany { return $this->hasMany(TeamInvite::class); } }
