@extends('layouts.admin')

@section('content')
<div class="card p-3 shadow-sm">
  <h3>Match #{{ $match->id }} — {{ $match->team1->name }} vs {{ $match->team2->name }}</h3>
  <p>Status: <b>{{ $match->status }}</b> | Current Set: <b>{{ $match->current_set }}</b></p>
</div>

<div class="row g-3">
  <div class="col-md-6">
    <div class="card p-3 shadow-sm">
      <h5>{{ $match->team1->name }} (Sets won: {{ $match->setsWonFor($match->team1_id) }})</h5>
      @php $stat = $match->stats->firstWhere('team_id',$match->team1_id); @endphp
      <form method="post" action="{{ route('matches.stats.update',[$match,$match->team1_id]) }}">@csrf
        <div class="row g-2">
          @foreach(['kills','digs','aces','assists','blocks','service'] as $f)
            <div class="col-md-4"><label class="form-label">{{ ucfirst($f) }}<input class="form-control" type="number" name="{{ $f }}" value="{{ $stat->$f }}"></label></div>
          @endforeach
        </div>
        <button class="btn btn-primary mt-2">Update Stats</button>
      </form>
    </div>
  </div>
  <div class="col-md-6">
    <div class="card p-3 shadow-sm">
      <h5>{{ $match->team2->name }} (Sets won: {{ $match->setsWonFor($match->team2_id) }})</h5>
      @php $stat = $match->stats->firstWhere('team_id',$match->team2_id); @endphp
      <form method="post" action="{{ route('matches.stats.update',[$match,$match->team2_id]) }}">@csrf
        <div class="row g-2">
          @foreach(['kills','digs','aces','assists','blocks','service'] as $f)
            <div class="col-md-4"><label class="form-label">{{ ucfirst($f) }}<input class="form-control" type="number" name="{{ $f }}" value="{{ $stat->$f }}"></label></div>
          @endforeach
        </div>
        <button class="btn btn-primary mt-2">Update Stats</button>
      </form>
    </div>
  </div>
</div>

<div class="card p-3 shadow-sm mt-3">
  <h5>Set Scores</h5>
  <table class="table">
    <tr><th>Set</th><th>{{ $match->team1->short_name ?? $match->team1->name }}</th><th>{{ $match->team2->short_name ?? $match->team2->name }}</th><th>Update</th></tr>
    @foreach($match->sets->sortBy('set_no') as $s)
      <tr>
        <td>{{ $s->set_no }}</td>
        <td>{{ $s->team1_score }}</td>
        <td>{{ $s->team2_score }}</td>
        <td>
          <form method="post" action="{{ route('matches.set.update',[$match,$s->set_no]) }}" class="d-flex gap-2">
            @csrf
            <input class="form-control" type="number" name="team1_score" min="0" max="50" value="{{ $s->team1_score }}">
            <input class="form-control" type="number" name="team2_score" min="0" max="50" value="{{ $s->team2_score }}">
            <button class="btn btn-outline-secondary">Save</button>
          </form>
        </td>
      </tr>
    @endforeach
  </table>
</div>

<div class="card p-3 shadow-sm mt-3">
  <h5>Public JSON</h5>
  <code>{{ url('/api/match/'.$match->id.'/scoreboard') }}</code>
</div>
@endsection
