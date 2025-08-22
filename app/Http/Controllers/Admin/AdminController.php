<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MatchVolly;
use App\Models\Team;
use App\Models\Player;

class AdminController extends Controller
{
    public function index()
    {
        return view('admin.dashboard',[
            'matchesCount'=>MatchVolly::count(),
            'teamsCount'=>Team::count(),
            'playersCount'=>Player::count(),
        ]);
    }
}
