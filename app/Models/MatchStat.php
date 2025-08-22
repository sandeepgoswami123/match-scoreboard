<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MatchStat extends Model
{
    use HasFactory;

    protected $fillable = ['matchvolly_id','team_id','kills','digs','aces','assists','blocks','service'];

    public function match(): BelongsTo { return $this->belongsTo(MatchVolly::class,'matchvolly_id'); }
    public function team(): BelongsTo { return $this->belongsTo(Team::class); }
}
