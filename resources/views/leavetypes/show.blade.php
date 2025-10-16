@extends('layouts.app')

@section('content')

<title>{{ __('general.LeaveType') }}</title>

@if(Auth::user()->roleid == 'Admin' OR Auth::user()->roleid == 'HR')

<div class="text-center text-success fs-4">{{ __('general.LeaveType_View') }}</div>

<div class="col-lg-4 offset-md-4 shadow p-2 mt-2 bg-body-tertiary rounded">

    <div class="card mb-3 shadow p-2 bg-body-tertiary rounded">
      <label class="input-group-text text-success" for="typeName">{{ __('general.LeaveType') }}</label>
      <input type="text" name="typename" id="typeName" class="form-control" aria-label="typeName" value="{{ $leavetypes->typename }}" disabled="true">
    </div>

    <a href="{{ route('leavetype.index') }}" class="btn btn-sm btn-success col-12";>{{ __('general.Back_To_List') }}</a>

</div>

</form>

@else
    <div class="badge bg-dark col-md-12" style="height: 2rem;">
      <h6>{{ __('general.Forbiden_Page_Access_User') }}</h6>
    </div>
@endif

@stop