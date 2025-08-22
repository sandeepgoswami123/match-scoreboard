<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Team;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class TeamController extends Controller
{
    public function index()  { return view('admin.teams.index', ['teams'=>Team::latest()->get()]); }
    public function create() { return view('admin.teams.create'); }

    public function store(Request $r) {
        $data = $r->validate([
            'name'=>'required|unique:teams,name',
            'short_name'=>'nullable|max:10',
            'logo'=>'nullable|image|max:2048',
        ]);
        $path = $r->file('logo')? $r->file('logo')->store('logos','public'):null;
        Team::create(['name'=>$data['name'],'short_name'=>$data['short_name']??null,'logo_path'=>$path]);
        return redirect()->route('teams.index')->with('ok','Team created');
    }

    public function edit(Team $team) { return view('admin.teams.edit', compact('team')); }

    public function update(Request $r, Team $team) {
        $data = $r->validate([
            'name'=>"required|unique:teams,name,{$team->id}",
            'short_name'=>'nullable|max:10',
            'logo'=>'nullable|image|max:2048',
        ]);
        if($r->file('logo')) {
            if($team->logo_path) Storage::disk('public')->delete($team->logo_path);
            $team->logo_path = $r->file('logo')->store('logos','public');
        }
        $team->fill(['name'=>$data['name'],'short_name'=>$data['short_name']??null])->save();
        return back()->with('ok','Updated');
    }

    public function destroy(Team $team) {
        if($team->logo_path) Storage::disk('public')->delete($team->logo_path);
        $team->delete();
        return back()->with('ok','Deleted');
    }
}
