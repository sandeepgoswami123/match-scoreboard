@extends('layouts.admin')

@section('content')
<div class="card p-3 shadow-sm">
  <h3>Add Team</h3>
  <form method="post" enctype="multipart/form-data" action="{{ route('teams.store') }}">@csrf
    <div class="row g-3">
      <div class="col-md-6"><label class="form-label">Name<input name="name" class="form-control" required></label></div>
      <div class="col-md-6"><label class="form-label">Short<input name="short_name" class="form-control"></label></div>
      <div class="col-md-6"><label class="form-label">Logo<input type="file" name="logo" class="form-control"></label></div>
    </div>
    <button class="btn btn-primary mt-3">Save</button>
  </form>
</div>
@endsection
