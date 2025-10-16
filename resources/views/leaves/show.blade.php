@extends('layouts.app')

@section('content')

<title>{{ __('general.Leave') }}</title>

<div class="text-center text-success fs-4">{{ __('general.Leave_View') }}</div>

<div class="col-lg-4 offset-md-4 shadow p-2 mt-2 bg-body-tertiary rounded">

    <div class="row">
        <div class="col-6">
            <div class="card mb-3 shadow p-2 bg-body-tertiary rounded">
              <label class="input-group-text text-success" for="userId">{{ __('general.Employee') }}</label>
              <input type="text" value="{!! $leaves->leaveUserName['name'] ?? ''!!}" class="form-control" disabled="true">
            </div>
        </div>

        <div class="col-6">
            <div class="card mb-3 shadow p-2 bg-body-tertiary rounded">
              <label class="input-group-text text-success" for="leaveTypeId">{{ __('general.Leave_Type_Name') }}</label>
              <input type="text" value="{!! $leaves->leaveType['typename'] ?? ''!!}" class="form-control" disabled="true">
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-6">
            <div class="card mb-3 shadow p-2 bg-body-tertiary rounded">
              <label class="input-group-text text-success" for="leaveDateFrom">{{ __('general.Leave_From') }}</label>
              <input type="text" value="{{ $leaves->leavedatefrom }}" class="form-control" disabled="true">
            </div>
        </div>

        <div class="col-6">
            <div class="card mb-3 shadow p-2 bg-body-tertiary rounded">
              <label class="input-group-text text-success" for="leaveDateTo">{{ __('general.Leave_To') }}</label>
              <input type="text" value="{{ $leaves->leavedateto }}" class="form-control" disabled="true">
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card mb-3 shadow p-2 bg-body-tertiary rounded">
              <label class="input-group-text text-success" for="reason">{{ __('general.Leave_Reason') }}</label>
              <input type="text" value="{{ $leaves->reason }}" class="form-control" disabled="true">
            </div>
        </div>
    </div>

    <a href="{{ route('leave.index') }}" class="btn btn-sm btn-success col-12";>{{ __('general.Back_To_List') }}</a>
    
</div>

@stop