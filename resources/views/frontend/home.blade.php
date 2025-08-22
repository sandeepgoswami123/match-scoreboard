@extends('frontend.layout')

@section('content')
<h2 class="mb-4 fw-bold text-primary text-center">🏆 Live Matches</h2>

<div class="row">
    @foreach($matches as $match)
        <div class="col-md-6 mb-4">
            <div class="card shadow-lg border-0 rounded-4">
                <div class="card-body p-4">
                    <h5 class="card-title fw-bold text-dark">{{ $match->team_a }} <span class="text-danger">vs</span> {{ $match->team_b }}</h5>
                    <p class="card-text text-muted">
                        Date: {{ \Carbon\Carbon::parse($match->match_date)->format('d M Y, h:i A') }}
                    </p>

                    <!-- Score Table -->
                    <table class="table table-bordered text-center align-middle mb-3">
                        <thead class="table-dark">
                            <tr>
                                <th>Set</th>
                                <th>{{ $match->team_a }}</th>
                                <th>{{ $match->team_b }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($match->sets as $set)
                            <tr>
                                <td>Set {{ $set->set_number }}</td>
                                <td class="fw-bold">{{ $set->score_a }}</td>
                                <td class="fw-bold">{{ $set->score_b }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>

                    <div class="d-flex justify-content-between">
                        <span class="badge bg-success px-3 py-2">Winner: {{ $match->winner ?? 'TBD' }}</span>
                        <a href="{{ route('frontend.match.show', $match->id) }}" class="btn btn-primary btn-sm rounded-pill">View Details →</a>
                    </div>
                </div>
            </div>
        </div>
    @endforeach
</div>
@endsection
