@extends('layouts.admin')

@section('content')
<div class="card p-3 shadow-sm">
  <h3>Create Match</h3>
  <form method="post" action="{{ route('matches.store') }}">@csrf
    <div class="row g-3">
      <div class="col-md-6"><label class="form-label">Team A
        <select name="team1_id" class="form-select">@foreach($teams as $t)<option value="{{ $t->id }}">{{ $t->name }}</option>@endforeach</select>
      </label></div>
      <div class="col-md-6"><label class="form-label">Team B
        <select name="team2_id" class="form-select">@foreach($teams as $t)<option value="{{ $t->id }}">{{ $t->name }}</option>@endforeach</select>
      </label></div>
      <div class="col-md-6"><label class="form-label">Starts at<input type="datetime-local" name="starts_at" class="form-control"></label></div>
    </div>
    <button class="btn btn-primary mt-3">Create</button>
  </form>
</div>
@endsection
