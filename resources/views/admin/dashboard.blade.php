@extends('layouts.admin')

@section('content')
<div class="row g-3">
  <div class="col-md-4">
    <div class="card shadow-sm"><div class="card-body"><h5>Total Matches</h5><h2>{{ $matchesCount }}</h2></div></div>
  </div>
  <div class="col-md-4">
    <div class="card shadow-sm"><div class="card-body"><h5>Total Teams</h5><h2>{{ $teamsCount }}</h2></div></div>
  </div>
  <div class="col-md-4">
    <div class="card shadow-sm"><div class="card-body"><h5>Total Players</h5><h2>{{ $playersCount }}</h2></div></div>
  </div>
</div>
@endsection
