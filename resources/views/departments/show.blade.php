@extends('layouts.app')

@section('content')

<title>{{ __('general.Department') }}</title>

<div class="text-center text-light fs-4">{{ __('general.Department') }} | {{ __('general.View') }}</div><hr>

<div class="col-md-4 offset-md-4 shadow p-2 mt-2 bg-body-tertiary rounded">

  <div class="card mb-3 shadow p-2 bg-body-tertiary rounded">
    <label class="input-group-text text-success" for="name">{{ __('general.Name') }}</label>
    <input type="text" name="name" id="name" class="form-control" aria-label="name" value="{{ $departments->name }}" disabled>
  </div>

  <a href="{{ route('department.index') }}" class="btn btn-sm btn-danger">{{ __('general.Cancel') }}</a>

</div>

@endsection