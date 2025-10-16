@extends('layouts.app')

@section('content')

<title>{{ __('general.Settings') }}</title>

@if(Auth::user()->roleid == 'Admin' OR Auth::user()->roleid == 'HR')

<form enctype="multipart/form-data" method="POST" action="{{ route('setting.update', $settings->id) }}">
        @csrf
        @method('PUT')

<div class="text-center text-success fs-4">{{ __('general.Settings') }}</div>

<div class="container shadow p-2 mt-2 bg-body-tertiary rounded">
  <div class="row p-3">

    <!-- {{ __('general.App_Name') }} -->
    <div class="card mb-3 shadow p-2 bg-body-tertiary rounded">
      <label class="input-group-text text-success" for="appName">{{ __('general.App_Name') }}</label>
      <input type="text" name="appname" id="appName" value="{{ $settings->appname }}" class="form-control" aria-label="appName" required="true">
    </div>

    <!-- {{ __('general.App_Maintenance') }} -->
    <!-- <div class="card mb-3 shadow p-2 bg-body-tertiary rounded">
      <label class="input-group-text text-success" for="AppMaintenance">{{ __('general.App_Maintenance_Mode') }}</label>
        <select required class="form-select" name="appstatus" id="AppMaintenance">
          <option value="{{ $settings->appstatus }}" readonly="true" selected>{{ $settings->appstatus }}</option>
          <option value="{{ __('general.Enabled') }}">{{ __('general.Enabled') }}</option>
          <option value="{{ __('general.Disabled') }}">{{ __('general.Disabled') }}</option>
        </select>
    </div> -->

    <!-- {{ __('general.Google_Analytic') }} -->
    <div class="card mb-3 shadow p-2 bg-body-tertiary rounded" style="width: 100%;">
      <div class="input-group">
        <label class="input-group-text text-success" for="googleAnalyticStatus">{{ __('general.Google_Analytic_Status') }}</label>
        <select required class="form-select" name="googleanalyticstatus" id="googleAnalyticStatus" aria-label="googleAnalyticStatus" disabled="true">
          <option value="{{ $settings->googleanalyticstatus }}" readonly="true" selected>{{ $settings->googleanalyticstatus }}</option>
          <option value="{{ __('general.Enabled') }}">{{ __('general.Enabled') }}</option>
          <option value="{{ __('general.Disabled') }}">{{ __('general.Disabled') }}</option>
        </select>
      </div>
      <label class="input-group-text text-success" for="googleAnalytic">{{ __('general.Google_Analytic_Code') }}</label>
      <textarea type="textarea" name="googleanalytic" id="googleAnalytic" rows="10" class="form-control" placeholder="{{ __('general.Google_Analytic_Code_Placeholder') }}" aria-label="googleAnalytic" disabled="true">{{ $settings->googleanalytic }}</textarea>
    </div>

  </div>

  <input type="submit" class="btn btn-sm btn-success" name="submit" value="{{ __('general.Submit') }}" style="width: 100%;">
  <!-- <a href="{{ url()->previous() }}" class="btn btn-sm btn-danger">{{ __('general.Cancel') }}</a> -->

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