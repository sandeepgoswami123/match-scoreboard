<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>NVL Scoreboard</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body{background:#0b1220;color:#e2e8f0}
    .scorecard{background:#111827;border-radius:16px;padding:18px;margin-bottom:16px;border:1px solid #1f2937}
    .team{display:flex;align-items:center;gap:10px}
    .team img{width:40px;height:40px;border-radius:8px;object-fit:cover;background:#0b1220}
    .badge-set{background:#1f2937;border:1px solid #334155;border-radius:10px;padding:4px 8px;margin-right:6px}
    .stat{background:#0b1220;border:1px solid #334155;border-radius:12px;padding:10px;text-align:center}
    .stat h4{margin:0;font-size:20px;color:#fff}
    .stat small{color:#94a3b8}
  </style>
</head>
<body>
  <div class="container py-4">
    <h2 class="mb-3">Nepal Volleyball League — Live Scoreboard</h2>

    @forelse($matches as $m)
      @php
        $t1 = $m->stats->firstWhere('team_id',$m->team1_id) ?? null;
        $t2 = $m->stats->firstWhere('team_id',$m->team2_id) ?? null;
      @endphp
      <div class="scorecard">
        <div class="d-flex justify-content-between align-items-center">
          <div class="team">
            @if($m->team1->logo_path) <img src="{{ asset('storage/'.$m->team1->logo_path) }}" alt=""> @endif
            <div>
              <div class="h5 m-0">{{ $m->team1->name }}</div>
              <div class="text-muted small">Sets won: {{ $m->setsWonFor($m->team1_id) }}</div>
            </div>
          </div>
          <div class="text-center">
            <div class="h6 text-uppercase text-muted">Set {{ $m->current_set }}</div>
            <div class="display-6 fw-bold text-white">
              {{ optional($m->sets->firstWhere('set_no',$m->current_set))->team1_score ?? 0 }}
              -
              {{ optional($m->sets->firstWhere('set_no',$m->current_set))->team2_score ?? 0 }}
            </div>
            <div class="mt-2">
              @foreach($m->sets->sortBy('set_no') as $s)
                <span class="badge-set">S{{ $s->set_no }}: {{ $s->team1_score }}-{{ $s->team2_score }}</span>
              @endforeach
            </div>
          </div>
          <div class="team" style="justify-content:flex-end">
            <div class="text-end">
              <div class="h5 m-0">{{ $m->team2->name }}</div>
              <div class="text-muted small">Sets won: {{ $m->setsWonFor($m->team2_id) }}</div>
            </div>
            @if($m->team2->logo_path) <img src="{{ asset('storage/'.$m->team2->logo_path) }}" alt=""> @endif
          </div>
        </div>

        <div class="row g-2 mt-3">
          <div class="col-6 col-md-2"><div class="stat"><h4>{{ $t1->kills ?? 0 }} / {{ $t2->kills ?? 0 }}</h4><small>Kills</small></div></div>
          <div class="col-6 col-md-2"><div class="stat"><h4>{{ $t1->digs ?? 0 }} / {{ $t2->digs ?? 0 }}</h4><small>Digs</small></div></div>
          <div class="col-6 col-md-2"><div class="stat"><h4>{{ $t1->aces ?? 0 }} / {{ $t2->aces ?? 0 }}</h4><small>Aces</small></div></div>
          <div class="col-6 col-md-2"><div class="stat"><h4>{{ $t1->assists ?? 0 }} / {{ $t2->assists ?? 0 }}</h4><small>Assists</small></div></div>
          <div class="col-6 col-md-2"><div class="stat"><h4>{{ $t1->blocks ?? 0 }} / {{ $t2->blocks ?? 0 }}</h4><small>Blocks</small></div></div>
          <div class="col-6 col-md-2"><div class="stat"><h4>{{ $t1->service ?? 0 }}% / {{ $t2->service ?? 0 }}%</h4><small>Service</small></div></div>
        </div>
      </div>
    @empty
      <div class="alert alert-info">No matches yet. Create one in Admin &raquo; Matches.</div>
    @endforelse
  </div>
</body>
</html>
