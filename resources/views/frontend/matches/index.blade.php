@extends('layouts.frontend')

@section('content')
<div class="container mt-4">
    <div class="row">
        @foreach($matches as $match)
        <div class="col-md-4 mb-4">
            <div class="card match-card shadow-sm">
                <div class="card-header bg-dark text-white text-center">
                    <h5 class="mb-0">{{ $match->team1 }} <span class="vs">vs</span> {{ $match->team2 }}</h5>
                </div>
                <div class="card-body text-center">
                    <p class="match-date">{{ \Carbon\Carbon::parse($match->date)->format('d M Y, h:i A') }}</p>
                    
                    <div class="score-box d-flex justify-content-around">
                        <div class="team-score">
                            <h4>{{ $match->team1_score }}</h4>
                            <small>{{ $match->team1 }}</small>
                        </div>
                        <div class="team-score">
                            <h4>{{ $match->team2_score }}</h4>
                            <small>{{ $match->team2 }}</small>
                        </div>
                    </div>

                    <a href="{{ route('matches.show', $match->id) }}" class="btn btn-primary btn-sm mt-3">
                        View Details
                    </a>
                </div>
                <div class="card-footer text-muted text-center">
                    Status: <span class="badge {{ $match->status == 'completed' ? 'bg-success' : 'bg-warning' }}">
                        {{ ucfirst($match->status) }}
                    </span>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection
