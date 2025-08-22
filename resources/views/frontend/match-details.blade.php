@extends('frontend.layout')

@section('content')
<div class="container mt-5">
    <!-- Match Header -->
    <div class="card shadow-lg border-0 mb-4">
        <div class="card-body text-center bg-dark text-white rounded">
            <h2 class="mb-0">{{ $match->team_a }} <span class="text-warning">vs</span> {{ $match->team_b }}</h2>
            <p class="mt-2">Date: {{ $match->match_date }} | Venue: {{ $match->venue }}</p>
        </div>
    </div>

    <!-- Match Summary -->
    <div class="row mb-4">
        <div class="col-md-6">
            <div class="card shadow-sm border-0">
                <div class="card-body text-center">
                    <h4 class="text-primary">{{ $match->team_a }}</h4>
                    <h2 class="fw-bold">{{ $match->score_a }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card shadow-sm border-0">
                <div class="card-body text-center">
                    <h4 class="text-danger">{{ $match->team_b }}</h4>
                    <h2 class="fw-bold">{{ $match->score_b }}</h2>
                </div>
            </div>
        </div>
    </div>

    <!-- Set-wise Breakdown -->
    <div class="card shadow-lg border-0">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Set Breakdown</h5>
        </div>
        <div class="card-body">
            <table class="table table-striped table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>Set</th>
                        <th>{{ $match->team_a }}</th>
                        <th>{{ $match->team_b }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($setScores as $set)
                        <tr>
                            <td>Set {{ $set->set_number }}</td>
                            <td>{{ $set->score_a }}</td>
                            <td>{{ $set->score_b }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Back Button -->
    <div class="mt-4 text-center">
        <a href="{{ url('/') }}" class="btn btn-secondary">⬅ Back to Matches</a>
    </div>
</div>
@endsection
