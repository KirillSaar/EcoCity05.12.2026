<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model; use Illuminate\Database\Eloquent\Relations\BelongsTo;
class VolunteerApplication extends Model { protected $fillable=['full_name','email','phone','participation_format','team_name','direction_id','preferred_times','comment','status','rejection_reason','user_id']; protected function casts(): array { return ['preferred_times'=>'array']; } public function direction(): BelongsTo { return $this->belongsTo(Direction::class); } public function user(): BelongsTo { return $this->belongsTo(User::class); } }
