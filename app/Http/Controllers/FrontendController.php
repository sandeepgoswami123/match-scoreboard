<?php

namespace App\Http\Controllers;

use App\Models\MatchVolly;

class FrontendController extends Controller
{
    public function index()
    {
        $matches = MatchVolly::with(['team1','team2'])->latest()->get();
        return view('frontend.scoreboard', compact('matches'));
    }

    public function show(MatchVolly $match)
    {
        $match->load(['team1','team2','sets','stats']);
        return view('frontend.scoreboard', ['matches'=>collect([$match])]);
    }
}
