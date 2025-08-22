@extends('layouts.admin')

@section('content')
<div class="card p-3 shadow-sm">
  <h3>Edit Team</h3>
  <form method="post" enctype="multipart/form-data" action="{{ route('teams.update',$team) }}">@csrf @method('put')
    <div class="row g-3">
      <div class="col-md-6"><label class="form-label">Name<input name="name" class="form-control" value="{{ $team->name }}" required></label></div>
      <div class="col-md-6"><label class="form-label">Short<input name="short_name" class="form-control" value="{{ $team->short_name }}"></label></div>
      <div class="col-md-6"><label class="form-label">Logo<input type="file" name="logo" class="form-control"></label></div>
      @if($team->logo_path)<div class="col-md-6"><img src="{{ asset('storage/'.$team->logo_path) }}" width="80"></div>@endif
    </div>
    <button class="btn btn-primary mt-3">Update</button>
  </form>
</div>
@endsection
