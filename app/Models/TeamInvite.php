<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model; use Illuminate\Database\Eloquent\Relations\BelongsTo;
class TeamInvite extends Model { protected $fillable=['team_id','created_by','token_hash','expires_at','max_uses','uses','revoked_at']; protected function casts(): array { return ['expires_at'=>'datetime','revoked_at'=>'datetime']; } public function team(): BelongsTo { return $this->belongsTo(Team::class); } }
