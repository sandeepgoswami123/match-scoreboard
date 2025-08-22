@extends('layouts.admin')

@section('content')
<div class="card p-3 shadow-sm">
  <h3>Edit Match #{{ $match->id }} — {{ $match->team1->name }} vs {{ $match->team2->name }}</h3>
  <form method="post" action="{{ route('matches.update',$match) }}">@csrf @method('put')
    <div class="row g-3">
      <div class="col-md-6"><label class="form-label">Status
        <select name="status" class="form-select">
          @foreach(['scheduled','ongoing','finished'] as $s)<option @selected($match->status==$s)>{{ $s }}</option>@endforeach
        </select>
      </label></div>
      <div class="col-md-6"><label class="form-label">Current Set<input type="number" min="1" max="5" name="current_set" class="form-control" value="{{ $match->current_set }}"></label></div>
    </div>
    <button class="btn btn-primary mt-3">Save</button>
  </form>
</div>
@endsection
