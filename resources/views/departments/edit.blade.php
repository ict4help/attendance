@extends('layouts.app')

@section('content')

<title>{{ __('general.Department') }}</title>

@if(Auth::user()->roleid == 'Admin' OR Auth::user()->roleid == 'HR')

<form enctype="multipart/form-data" method="POST" action="{{ route('department.update', $departments->id) }}">
  @csrf
  @method('PUT')

<div class="text-center text-success fs-4">{{ __('general.Department_Edit') }}</div>

<div class="col-md-4 offset-md-4 shadow p-2 mt-2 bg-body-tertiary rounded">

  <div class="card mb-3 shadow p-2 bg-body-tertiary rounded">
    <label class="input-group-text text-success" for="depName">{{ __('general.Department') }}</label>
    <input type="text" name="depname" id="depName" class="form-control" aria-label="depName" value="{{ $departments->depname }}" required="true">
  </div>

  <input type="submit" class="btn btn-sm btn-success" name="submit" value="{{ __('general.Submit') }}">
  <a href="{{ route('department.index') }}" class="btn btn-sm btn-danger">{{ __('general.Cancel') }}</a>

</div>

</form>

@else
    <div class="badge bg-dark col-md-12" style="height: 2rem;">
      <h6>{{ __('general.Forbiden_Page_Access_User') }}</h6>
    </div>
@endif

@stop

@section('javascript')

<script>
    window._token = '{{ csrf_token() }}';
    window.route_mass_crud_entries_destroy = '{{ route('department.mass_destroy') }}';
</script>

@endsection