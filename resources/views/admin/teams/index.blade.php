@extends('layouts.admin')

@section('content')
<div class="card p-3 shadow-sm">
  <div class="d-flex justify-content-between align-items-center">
    <h3>Teams</h3>
    <a class="btn btn-primary" href="{{ route('teams.create') }}">Add Team</a>
  </div>
  <table class="table mt-3">
    <tr><th>Logo</th><th>Name</th><th>Short</th><th>Actions</th></tr>
    @foreach($teams as $t)
      <tr>
        <td>@if($t->logo_path)<img src="{{ asset('storage/'.$t->logo_path) }}" width="40">@endif</td>
        <td>{{ $t->name }}</td>
        <td>{{ $t->short_name }}</td>
        <td class="d-flex gap-2">
          <a class="btn btn-sm btn-outline-secondary" href="{{ route('teams.edit',$t) }}">Edit</a>
          <form action="{{ route('teams.destroy',$t) }}" method="post">@csrf @method('delete') <button class="btn btn-sm btn-outline-danger">Delete</button></form>
        </td>
      </tr>
    @endforeach
  </table>
</div>
@endsection
