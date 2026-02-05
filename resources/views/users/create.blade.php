@extends('layouts.app')

@section('content')

<title>{{ __('general.Users') }}</title>

@if(Auth::user()->roleid == 'Admin' OR Auth::user()->roleid == 'HR')

<form enctype="multipart/form-data" method="POST" action="{{ route('user.store') }}">
        @csrf

<div class="text-center text-light fs-4">{{ __('general.User_Create') }}</div>

<div class="shadow p-2 mt-2 bg-body-tertiary rounded">
    <div class="row justify-content-center">

    <div class="col-md-12 mb-3">
      <div class="card shadow p-2 bg-body-tertiary rounded">
        <label class="input-group-text text-success" for="userName">{{ __('general.User_Name') }}</label>
        <input type="text" minlength="4" maxlength="45" name="name" value="{{ old('name') }}" id="userName" class="form-control" aria-label="userName" required="true">
      </div>
    </div>

    <div class="col-md-2 mb-3">
      <div class="card shadow p-2 bg-body-tertiary rounded">
        <label class="input-group-text text-success" for="userCode">{{ __('general.User_Code') }}</label>
        <input type="text" minlength="3" maxlength="10" name="usercode" value="{{ old('usercode') }}" id="userCode" class="form-control" aria-label="userCode" required="true">
      </div>
    </div>

    <div class="col-md-2 mb-3">
      <div class="card shadow p-2 bg-body-tertiary rounded">
        <label class="input-group-text text-success" for="userEmail">{{ __('general.User_Email') }}</label>
        <input type="text" minlength="3" maxlength="45" name="email" value="{{ old('email') }}" id="userEmail" class="form-control" aria-label="userEmail" required="true">
        @if($errors->has('email'))<p class="help-block">{{ $errors->first('email') }}</p>@endif
      </div>
    </div>

    <div class="col-md-2 mb-3">
      <div class="card shadow p-2 bg-body-tertiary rounded">
        <label class="input-group-text text-success" for="userPassword">{{ __('general.User_Password') }}</label>
        <input type="password" name="password" minlength="6" maxlength="20" id="userPassword" class="form-control" aria-label="userPassword" required="true">
        @if($errors->has('password'))<p class="help-block">{{ $errors->first('password') }}</p>@endif
      </div>
    </div>

    <div class="col-md-2 mb-3">
      <div class="card shadow p-2 bg-body-tertiary rounded">
        <label class="input-group-text text-success" for="userRole">{{ __('general.User_Role') }}</label>
        <select class="form-select" name="roleid" id="userRole" aria-label="userRole" required="true">
          <option value="" disabled selected>{{ __('general.Placeholder') }}</option>
          <option value="{{ __('general.HR') }}">{{ __('general.HR') }}</option>
          <option value="{{ __('general.Manager') }}">{{ __('general.Manager') }}</option>
          <option value="{{ __('general.User') }}">{{ __('general.User') }}</option>
        </select>
      </div>
    </div>

    <div class="col-md-2 mb-3">
      <div class="card shadow p-2 bg-body-tertiary rounded">
        <label class="input-group-text text-success" for="userStatus">{{ __('general.User_Status') }}</label>
        <select class="form-select" name="userstatus" id="userStatus" aria-label="userStatus" required="true">
          <option value="" disabled selected>{{ __('general.Placeholder') }}</option>
          <option value="{{ __('general.Enabled') }}">{{ __('general.Enabled') }}</option>
          <option value="{{ __('general.Disabled') }}">{{ __('general.Disabled') }}</option>
        </select>
      </div>
    </div>

    <div class="col-md-2 mb-3">
      <div class="card shadow p-2 bg-body-tertiary rounded">
        <label class="input-group-text text-success" for="depId">{{ __('general.Department') }}</label>
        <select class="form-select" name="depid" id="depId" aria-label="depId" required="true" required="true">
          <option value="" disabled selected>{{ __('general.Placeholder') }}</option>
          @foreach($departments as $department) <option value="{{ $department->id }}">{{ $department->depname }}</option>@endforeach
        </select>
      </div>
    </div>

  </div>

  <input type="submit" class="btn btn-sm btn-success" name="submit" value="{{ __('general.Submit') }}">
  <a href="{{ route('user.index') }}" class="btn btn-sm btn-danger">{{ __('general.Cancel') }}</a>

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
        window.route_mass_crud_entries_destroy = '{{ route('setting.mass_destroy') }}';
    </script>

@endsection