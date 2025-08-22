<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MatchVolly;
use App\Models\MatchStat;
use App\Models\SetScore;
use App\Models\Team;
use Illuminate\Http\Request;

class MatchVollyController extends Controller
{
    public function index() {
        $matches = MatchVolly::with(['team1','team2','sets','stats'])->latest()->get();
        return view('admin.matches.index', compact('matches'));
    }

    public function create() {
        return view('admin.matches.create', ['teams'=>Team::all()]);
    }

    public function store(Request $r) {
        $data = $r->validate([
            'team1_id'=>'required|different:team2_id|exists:teams,id',
            'team2_id'=>'required|exists:teams,id',
            'starts_at'=>'nullable|date',
        ]);
        $m = MatchVolly::create($data + ['status'=>'scheduled','current_set'=>1]);
        foreach (range(1,5) as $i) SetScore::create(['matchvolly_id'=>$m->id,'set_no'=>$i]);
        foreach ([$m->team1_id,$m->team2_id] as $tid) MatchStat::create(['matchvolly_id'=>$m->id,'team_id'=>$tid]);
        return redirect()->route('matches.index')->with('ok','Match created');
    }

    public function show(MatchVolly $match) {
        $match->load(['team1.players','team2.players','sets','stats']);
        return view('admin.matches.show', compact('match'));
    }

    public function edit(MatchVolly $match) {
        return view('admin.matches.edit', ['match'=>$match->load('sets','stats','team1','team2')]);
    }

    public function update(Request $r, MatchVolly $match) {
        $data = $r->validate([
            'status'=>'required|in:scheduled,ongoing,finished',
            'current_set'=>'required|integer|min:1|max:5',
        ]);
        $match->update($data);
        return back()->with('ok','Match updated');
    }

    public function updateSet(Request $r, MatchVolly $match, int $setNo) {
        $data = $r->validate([
            'team1_score'=>'required|integer|min:0|max:50',
            'team2_score'=>'required|integer|min:0|max:50',
        ]);
        $set = $match->sets()->where('set_no',$setNo)->firstOrFail();
        $set->update($data);
        return back()->with('ok',"Set $setNo updated");
    }

    public function updateStats(Request $r, MatchVolly $match, int $teamId) {
        $data = $r->validate([
            'kills'=>'required|integer|min:0|max:200',
            'digs'=>'required|integer|min:0|max:200',
            'aces'=>'required|integer|min:0|max:200',
            'assists'=>'required|integer|min:0|max:200',
            'blocks'=>'required|integer|min:0|max:200',
            'service'=>'required|integer|min:0|max:100',
        ]);
        $stat = $match->stats()->where('team_id',$teamId)->firstOrFail();
        $stat->update($data);
        return back()->with('ok','Stats updated');
    }
}
