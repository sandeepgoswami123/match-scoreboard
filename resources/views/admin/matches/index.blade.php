@extends('layouts.admin')

@section('content')
<div class="card p-3 shadow-sm">
  <div class="d-flex justify-content-between align-items-center">
    <h3>Matches</h3>
    <a class="btn btn-primary" href="{{ route('matches.create') }}">Create Match</a>
  </div>
  <table class="table mt-3">
    <tr><th>ID</th><th>Teams</th><th>Status</th><th>Set</th><th>Actions</th></tr>
    @foreach($matches as $m)
      <tr>
        <td>#{{ $m->id }}</td>
        <td>{{ $m->team1->name }} vs {{ $m->team2->name }}</td>
        <td>{{ ucfirst($m->status) }}</td>
        <td>{{ $m->current_set }}</td>
        <td class="d-flex gap-2">
          <a class="btn btn-sm btn-outline-secondary" href="{{ route('matches.show',$m) }}">Open</a>
          <a class="btn btn-sm btn-outline-secondary" href="{{ route('matches.edit',$m) }}">Edit</a>
        </td>
      </tr>
    @endforeach
  </table>
</div>
@endsection
