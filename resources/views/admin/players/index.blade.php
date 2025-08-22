@extends('layouts.admin')

@section('content')
<div class="card p-3 shadow-sm">
  <div class="d-flex justify-content-between align-items-center">
    <h3>Players</h3>
    <a class="btn btn-primary" href="{{ route('players.create') }}">Add Player</a>
  </div>
  <table class="table mt-3">
    <tr><th>Name</th><th>#</th><th>Captain</th><th>Team</th><th>Actions</th></tr>
    @foreach($players as $p)
      <tr>
        <td>{{ $p->name }}</td>
        <td>{{ $p->jersey_no }}</td>
        <td>{{ $p->is_captain?'C':'' }}</td>
        <td>{{ $p->team->name }}</td>
        <td class="d-flex gap-2">
          <a class="btn btn-sm btn-outline-secondary" href="{{ route('players.edit',$p) }}">Edit</a>
          <form action="{{ route('players.destroy',$p) }}" method="post">@csrf @method('delete') <button class="btn btn-sm btn-outline-danger">Delete</button></form>
        </td>
      </tr>
    @endforeach
  </table>
  {{ $players->links() }}
</div>
@endsection
