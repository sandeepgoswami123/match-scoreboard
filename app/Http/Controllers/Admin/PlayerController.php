<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Player;
use App\Models\Team;
use Illuminate\Http\Request;

class PlayerController extends Controller
{
    public function index()  {
        return view('admin.players.index', ['players'=>Player::with('team')->latest()->paginate(20)]);
    }
    public function create() { return view('admin.players.create', ['teams'=>Team::all()]); }

    public function store(Request $r) {
        $data = $r->validate([
            'team_id'=>'required|exists:teams,id',
            'name'=>'required',
            'jersey_no'=>'nullable|integer|min:0',
            'is_captain'=>'nullable|boolean',
            'position'=>'nullable|string|max:50',
        ]);
        Player::create($data);
        return redirect()->route('players.index')->with('ok','Player added');
    }

    public function edit(Player $player) {
        return view('admin.players.edit', ['player'=>$player,'teams'=>Team::all()]);
    }

    public function update(Request $r, Player $player) {
        $data = $r->validate([
            'team_id'=>'required|exists:teams,id',
            'name'=>'required',
            'jersey_no'=>'nullable|integer|min:0',
            'is_captain'=>'nullable|boolean',
            'position'=>'nullable|string|max:50',
        ]);
        $player->update($data);
        return back()->with('ok','Updated');
    }

    public function destroy(Player $player) {
        $player->delete();
        return back()->with('ok','Deleted');
    }
}
