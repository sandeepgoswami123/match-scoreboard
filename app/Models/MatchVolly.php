<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MatchVolly extends Model
{
    use HasFactory;
 protected $table = 'matchvollies';

    protected $fillable = ['team1_id','team2_id','status','current_set','starts_at'];
    protected $casts = ['starts_at'=>'datetime'];
    

    public function team1(): BelongsTo { return $this->belongsTo(Team::class,'team1_id'); }
    public function team2(): BelongsTo { return $this->belongsTo(Team::class,'team2_id'); }
    public function sets(): HasMany { return $this->hasMany(SetScore::class,'matchvolly_id'); }
    public function stats(): HasMany { return $this->hasMany(MatchStat::class,'matchvolly_id'); }

    public function setsWonFor(int $teamId): int {
        return $this->sets->filter(fn($s) =>
            ($s->team1_score > $s->team2_score && $teamId === $this->team1_id) ||
            ($s->team2_score > $s->team1_score && $teamId === $this->team2_id)
        )->count();
    }
}
