<?php

namespace App\Http\Controllers;

use App\Models\MatchVolly;

class ScoreboardController extends Controller
{
    public function show(int $id)
    {
        $m = MatchVolly::with(['team1.players','team2.players','sets','stats.team'])->findOrFail($id);

        $team1Stat = $m->stats->firstWhere('team_id',$m->team1_id);
        $team2Stat = $m->stats->firstWhere('team_id',$m->team2_id);

        return response()->json([
            'match' => [
                'id' => $m->id,
                'status' => $m->status,
                'current_set' => $m->current_set,
            ],
            'teams' => [
                'team1' => [
                    'id'=>$m->team1->id, 'name'=>$m->team1->name, 'logo'=>$m->team1->logo_path,
                    'players'=>$m->team1->players,
                    'sets_won'=>$m->setsWonFor($m->team1_id),
                    'stats'=>$team1Stat
                ],
                'team2' => [
                    'id'=>$m->team2->id, 'name'=>$m->team2->name, 'logo'=>$m->team2->logo_path,
                    'players'=>$m->team2->players,
                    'sets_won'=>$m->setsWonFor($m->team2_id),
                    'stats'=>$team2Stat
                ],
            ],
            'sets' => $m->sets->sortBy('set_no')->values(),
        ]);
    }
}
