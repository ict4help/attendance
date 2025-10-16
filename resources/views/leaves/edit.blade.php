@extends('layouts.app')

@php
use Carbon\Carbon;
@endphp

@section('content')

@section('title', __('general.Leave'))

@if(Auth::user()->roleid == 'Admin' OR Auth::user()->roleid == 'HR')
    <div class="badge bg-dark col-md-12" style="height: 2rem;">
      <h6>{{ __('general.Forbiden_Page_Access_HR') }}</h6>
    </div>
@else

<form enctype="multipart/form-data" method="POST" action="{{ route('leave.update', $leave->id) }}">
    @csrf
    @method('PUT')

<div class="text-center text-success fs-4">{{ __('general.Leave_Edit') }}</div>

<div class="col-lg-4 offset-md-4 shadow p-2 mt-2 bg-body-tertiary rounded">

    <div class="row">
        <div class="col-6">
            <div class="card mb-3 shadow p-2 bg-body-tertiary rounded">
              <label class="input-group-text text-success" for="userId">{{ __('general.Employee') }}</label>
              <input type="text" name="userid" id="userId" value="{!! $leave->leaveUserName['name'] ?? ''!!}" class="form-control" aria-label="userId" readonly="true">
            </div>
        </div>

        <div class="col-6">
            <div class="card mb-3 shadow p-2 bg-body-tertiary rounded">
              <label class="input-group-text text-success" for="leaveTypeId">{{ __('general.Leave_Type_Name') }}</label>
              <select class="form-select" name="leavetypeid" id="leaveTypeId" aria-label="leaveTypeId" required>
                @foreach($leavetypesids as $leavetype)
                    <option value="{{ $leavetype->id }}"
                        @if($leavetype->id == $leave->leavetypeid) selected @endif>
                        {{ $leavetype->typename }}
                    </option>
                @endforeach
            </select>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-6">
            <div class="card mb-3 shadow p-2 bg-body-tertiary rounded">
              <label class="input-group-text text-success" for="leaveDateFrom">{{ __('general.Leave_From') }}</label>
              <input type="date" name="leavedatefrom" value="{{Carbon::parse($leave->leavedatefrom)->format('Y-m-d')}}" id="leaveDateFrom" class="form-control" aria-label="leaveDateFrom" value="{{ $leave->leavedatefrom }}" required="true">
            </div>
        </div>

        <div class="col-6">
            <div class="card mb-3 shadow p-2 bg-body-tertiary rounded">
              <label class="input-group-text text-success" for="leaveDateTo">{{ __('general.Leave_To') }}</label>
              <input type="date" name="leavedateto" value="{{Carbon::parse($leave->leavedateto)->format('Y-m-d')}}" id="leaveDateTo" class="form-control" aria-label="leaveDateTo" value="{{ $leave->leavedateto }}" required="true">
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card mb-3 shadow p-2 bg-body-tertiary rounded">
              <label class="input-group-text text-success" for="reason">{{ __('general.Leave_Reason') }}</label>
              <input type="text" name="reason" id="reason" class="form-control" aria-label="reason" value="{{ $leave->reason }}" required="true">
            </div>
        </div>
    </div>

    <input type="submit" class="btn btn-sm btn-success" name="submit" value="{{ __('general.Update') }}">
    <a href="{{ route('leave.index') }}" class="btn btn-sm btn-danger">{{ __('general.Cancel') }}</a>
    
    <p class="d-inline-flex mt-2">
      <button class="btn btn-sm btn-outline-dark text-center" type="button" style="width: 10rem;" data-bs-toggle="collapse" data-bs-target="#collapseLeaveEdit" aria-expanded="false" aria-controls="collapseLeaveEdit">
        <img src="{{route('uploadIcon.getIconDashboard', ['importance-20.png'])}}" class="start-0 px-2"></img>{{ __('general.Good_To_Know') }}
      </button>
    </p>
    <div class="collapse" id="collapseLeaveEdit">
      <div class="card card-body">
        {{ __('general.Leave_Day_Update_Booked') }}
      </div>
    </div>

</div>

</form>

@endif

@stop

@section('javascript')

    <script>
        window._token = '{{ csrf_token() }}';
        window.route_mass_crud_entries_destroy = '{{ route('leave.mass_destroy') }}';
    </script>

    <script src="{{ url('public/quickadmin/js') }}/timepicker.js"></script>

<script type="text/javascript">
$('#leavedatefrom').datetimepicker({
    dateFormat: "yy-mm-dd",
    timeFormat:  "HH:mm:ss"
});
</script>
<script type="text/javascript">
$('#leavedateto').datetimepicker({
    dateFormat: "yy-mm-dd",
    timeFormat:  "HH:mm:ss"
});
</script>

@endsection