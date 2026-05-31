@extends('layouts.app')

@section('content')

<title>{{ __('general.Holidays') }}</title>

@if(Auth::user()->roleid == 'Admin' OR Auth::user()->roleid == 'HR')

<form enctype="multipart/form-data" method="POST" action="{{ route('holiday.store') }}">
        @csrf

<div class="text-center text-light fs-4">{{ __('general.Holiday_Create') }}</div><hr>

<div class="col-md-4 offset-md-4 shadow p-2 mt-2 bg-body-tertiary rounded">

    <div class="row">
        <div class="col-6">
            <div class="card mb-3 shadow p-2 bg-body-tertiary rounded">
              <label class="input-group-text text-success" for="freeDay">{{ __('general.Holidays') }}</label>
              <input type="text" name="freeday" id="freeDay" class="form-control datepicker" aria-label="freeDay" required placeholder="{{ __('general.Saturdays_Sundays') }}">
            </div>
        </div>
    
        <div class="col-6">
            <div class="card mb-3 shadow p-2 bg-body-tertiary rounded">
              <label class="input-group-text text-success" for="workDay">{{ __('general.Working_Days') }}</label>
              <input type="number" min="0" step="1" name="workday" id="workDay" class="form-control" aria-label="workDay" required placeholder="20, 21, 22...">
            </div>
        </div>
    </div>

    <input type="submit" class="btn btn-sm btn-success" name="submit" value="{{ __('general.Submit') }}">
    <a href="{{ route('holiday.index') }}" class="btn btn-sm btn-danger">{{ __('general.Cancel') }}</a>
    <button class="btn btn-sm btn-dark text-center" type="button" style="width: 10rem;" data-bs-toggle="collapse" data-bs-target="#collapseHolidaysCreate" aria-expanded="false" aria-controls="collapseHolidaysCreate">
        <i class="bi bi-info-square start-0 px-2 fs-5"></i>{{ __('general.Good_To_Know') }}
    </button>
    <div class="collapse" id="collapseHolidaysCreate">
      <div class="card card-body text-dark">
        {{ __('general.Holiday_Working_Days_Description') }}
      </div>
    </div>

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
        window.route_mass_crud_entries_destroy = '{{ route('holiday.mass_destroy') }}';
    </script>

@endsection