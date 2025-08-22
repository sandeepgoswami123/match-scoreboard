@extends('layouts.admin')

@section('content')
<div class="card p-3 shadow-sm">
  <h3>Edit Player</h3>
  <form method="post" action="{{ route('players.update',$player) }}">@csrf @method('put')
    <div class="row g-3">
      <div class="col-md-6"><label class="form-label">Name<input class="form-control" name="name" value="{{ $player->name }}" required></label></div>
      <div class="col-md-6"><label class="form-label">Team
        <select class="form-select" name="team_id">@foreach($teams as $t)<option value="{{ $t->id }}" @selected($t->id==$player->team_id)>{{ $t->name }}</option>@endforeach</select>
      </label></div>
      <div class="col-md-4"><label class="form-label">Jersey #<input class="form-control" name="jersey_no" type="number" value="{{ $player->jersey_no }}"></label></div>
      <div class="col-md-4"><label class="form-label">Position<input class="form-control" name="position" value="{{ $player->position }}"></label></div>
      <div class="col-md-4"><label class="form-check"><input type="checkbox" class="form-check-input" name="is_captain" value="1" @checked($player->is_captain)> Captain</label></div>
    </div>
    <button class="btn btn-primary mt-3">Update</button>
  </form>
</div>
@endsection
