<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model; use Illuminate\Database\Eloquent\Relations\BelongsTo;
class EventStatusHistory extends Model { protected $fillable=['event_id','user_id','from_status','to_status','comment']; public function user(): BelongsTo { return $this->belongsTo(User::class); } public function event(): BelongsTo { return $this->belongsTo(Event::class); } }
