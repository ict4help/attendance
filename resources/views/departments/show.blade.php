@extends('layouts.app')

@section('content')

<title>{{ __('general.Department') }}</title>

<div class="text-center text-light fs-4">{{ __('general.Department') }} | {{ __('general.View') }}</div>

<div class="col-md-4 offset-md-4 shadow p-2 mt-2 bg-body-tertiary rounded">

  <div class="card mb-3 shadow p-2 bg-body-tertiary rounded">
    <label class="input-group-text text-success" for="depName">{{ __('general.Department') }}</label>
    <input type="text" name="depname" id="depName" class="form-control" aria-label="depName" value="{{ $departments->depname }}" readonly>
  </div>

  <input type="submit" class="btn btn-sm btn-success" name="submit" value="{{ __('general.Submit') }}">
  <a href="{{ route('department.index') }}" class="btn btn-sm btn-danger">{{ __('general.Cancel') }}</a>

</div>

@endsection