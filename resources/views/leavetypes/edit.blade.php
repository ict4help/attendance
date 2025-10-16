@extends('layouts.app')

@section('content')

<title>{{ __('general.LeaveType') }}</title>

@if(Auth::user()->roleid == 'Admin' OR Auth::user()->roleid == 'HR')

<form enctype="multipart/form-data" method="POST" action="{{ route('leavetype.update', $leavetypes->id) }}">
        @csrf
        @method('PUT')

<div class="text-center text-success fs-4">{{ __('general.LeaveType_Create') }}</div>

<div class="col-lg-4 offset-md-4 shadow p-2 mt-2 bg-body-tertiary rounded">

    <div class="card mb-3 shadow p-2 bg-body-tertiary rounded">
      <label class="input-group-text text-success" for="typeName">{{ __('general.LeaveType') }}</label>
      <input type="text" name="typename" id="typeName" class="form-control" aria-label="typeName" value="{{ $leavetypes->typename }}" required="true">
    </div>

    <input type="submit" class="btn btn-sm btn-success" name="submit" value="{{ __('general.Submit') }}">
    <a href="{{ route('leavetype.index') }}" class="btn btn-sm btn-danger">{{ __('general.Cancel') }}</a>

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
        window.route_mass_crud_entries_destroy = '{{ route('leave.mass_destroy') }}';
    </script>

@endsection