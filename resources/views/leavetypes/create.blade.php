@extends('layouts.app')

@section('content')

<title>{{ __('general.LeaveType') }}</title>

@if(Auth::user()->roleid == 'Admin' OR Auth::user()->roleid == 'HR')

<form enctype="multipart/form-data" method="POST" action="{{ route('leavetype.store') }}">
        @csrf

<div class="text-center text-light fs-4">{{ __('general.LeaveType_Create') }}</div><hr>

<div class="col-lg-4 offset-md-4 shadow p-2 mt-2 bg-body-tertiary rounded">

    <div class="col-sm-12 mb-4">
        <label class="form-label" for="typeName">{{ __('general.Name') }}</label>
        <input type="text" name="typename" id="typeName" class="form-control" aria-label="typeName" placeholder="{{ __('general.LeaveType_Name_Placeholder') }}" required>
    </div>

    <div class="col-sm-12 mb-4">
        <label class="form-label" for="isPaid">{{ __('general.IsPaid') }}</label>
        <select class="form-select" name="ispaid" id="isPaid" aria-label="isPaid" required>
            <option value="" disabled selected>{{ __('general.Placeholder') }}</option>
            <option value="{{ __('YES') }}">{{ __('general.YES') }}</option>
            <option value="{{ __('NO') }}">{{ __('general.NO') }}</option>
        </select>
    </div>

    <div class="col-sm-12 mb-4">
        <label class="form-label" for="isWorkingDay">{{ __('general.IsWorkingDay') }}</label>
        <select class="form-select" name="isworkingday" id="isWorkingDay" aria-label="isWorkingDay" required>
            <option value="" disabled selected>{{ __('general.Placeholder') }}</option>
            <option value="{{ __('YES') }}">{{ __('general.YES') }}</option>
            <option value="{{ __('NO') }}">{{ __('general.NO') }}</option>
        </select>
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
        window.route_mass_crud_entries_destroy = '{{ route('leavetype.mass_destroy') }}';
    </script>

@endsection