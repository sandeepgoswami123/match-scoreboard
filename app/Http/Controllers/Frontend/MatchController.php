<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\MatchVolly;
use App\Models\SetScore;

class MatchController extends Controller
{
    public function show($id)
    {
        // Main match
        $match = MatchVolly::findOrFail($id);

        // All set scores for this match
        $setScores = SetScore::where('match_model_id', $id)->get();

        return view('frontend.match-details', compact('match', 'setScores'));
    }
}
