@extends('layouts.app')

@section('content')

<title>{{ __('general.Leave') }}</title>

@if(Auth::user()->roleid == 'Admin' OR Auth::user()->roleid == 'HR')
    <div class="badge bg-dark col-md-12" style="height: 2rem;">
      <h6>{{ __('general.Forbiden_Page_Access_HR') }}</h6>
    </div>
@else

<form enctype="multipart/form-data" method="POST" action="{{ route('leave.store') }}">
    @csrf

    <div class="text-center text-light fs-4">
        {{ __('general.Leave_Create') }}
    </div><hr>

    <div class="col-lg-4 offset-md-4 shadow p-2 mt-2 bg-body-tertiary rounded">

        <div class="row">
            <div class="col-6">
                <div class="card mb-3 shadow p-2 bg-body-tertiary rounded">
                  <label class="form-label text-success" for="empCode">{{ __('general.Employee') }}</label>
                  <input type="text" name="emp_code" id="empCode" value="{{ $userlogin }}" class="form-control bg-secondary bg-opacity-25" aria-label="empCode" readonly="true" required>
                </div>
            </div>

            <div class="col-6">
                <div class="card mb-3 shadow p-2 bg-body-tertiary rounded">
                  <label class="form-label text-success" for="leaveTypeId">{{ __('general.Leave_Type_Name') }}</label>
                  <select class="form-select" name="leavetypeid" id="leaveTypeId" aria-label="leaveTypeId" required>
                    <option value="" disabled selected>{{ __('general.Placeholder') }}</option>
                    @foreach($leavetypesids as $leavetypesid) <option value="{{ $leavetypesid->id }}">{{ $leavetypesid->typename }}</option>@endforeach
                  </select>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-6">
                <div class="card mb-3 shadow p-2 bg-body-tertiary rounded">
                  <label class="form-label text-success" for="leaveDateFrom">{{ __('general.Leave_From') }}</label>
                  <input type="date" name="leavedatefrom" id="leaveDateFrom" class="form-control" aria-label="leaveDateFrom" required>
                </div>
            </div>

            <div class="col-6">
                <div class="card mb-3 shadow p-2 bg-body-tertiary rounded">
                  <label class="form-label text-success" for="leaveDateTo">{{ __('general.Leave_To') }}</label>
                  <input type="date" name="leavedateto" id="leaveDateTo" class="form-control" aria-label="leaveDateTo" required>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="card mb-3 shadow p-2 bg-body-tertiary rounded">
                  <label class="form-label text-success" for="reason">{{ __('general.Leave_Reason') }}</label>
                  <input type="text" name="reason" maxlength="45" id="reason" class="form-control" aria-label="reason" required placeholder="45 char.">
                </div>
            </div>
        </div>

        <input type="submit" class="btn btn-sm btn-success" name="submit" value="{{ __('general.Submit') }}">
        <a href="{{ route('leave.index') }}" class="btn btn-sm btn-danger">{{ __('general.Cancel') }}</a>
        

        <button class="btn btn-sm btn-dark text-center" type="button" style="width: 10rem;" data-bs-toggle="collapse" data-bs-target="#collapseLeaveCreate" aria-expanded="false" aria-controls="collapseLeaveCreate">
            <i class="bi bi-info-square start-0 px-2 fs-5"></i>{{ __('general.Good_To_Know') }}
        </button>

        <div class="collapse" id="collapseLeaveCreate">
          <div class="card card-body text-dark">
            {{ __('general.Leave_Day_From') }}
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