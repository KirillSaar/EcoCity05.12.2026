<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model; use Illuminate\Database\Eloquent\Relations\BelongsTo; use Illuminate\Database\Eloquent\Relations\HasMany;
class EventRegistration extends Model { protected $fillable=['event_id','team_id','status','registered_at','cancel_reason']; protected function casts(): array { return ['registered_at'=>'datetime']; } public function event(): BelongsTo { return $this->belongsTo(Event::class); } public function team(): BelongsTo { return $this->belongsTo(Team::class); } public function participants(): HasMany { return $this->hasMany(RegistrationParticipant::class); } }
