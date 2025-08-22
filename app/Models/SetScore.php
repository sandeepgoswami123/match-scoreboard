<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SetScore extends Model
{
    use HasFactory;

    protected $fillable = ['matchvolly_id','set_no','team1_score','team2_score'];

    public function match(): BelongsTo { return $this->belongsTo(MatchVolly::class,'matchvolly_id'); }
}
