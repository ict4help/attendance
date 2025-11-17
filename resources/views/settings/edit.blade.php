@extends('layouts.app')

@section('content')

<title>{{ __('general.Settings') }}</title>

@if(Auth::user()->roleid == 'Admin' OR Auth::user()->roleid == 'HR')

<div class="fs-4">{{ __('general.Settings') }}</div><hr>

@include('settings.artisancommands')

<div class="row text-center justify-content-center">
    <div class="col-12">
    	<div class="card p-4 mb-4">
			<form enctype="multipart/form-data" method="POST" action="{{ route('setting.update', $settings->id) }}">
				@csrf
				@method('PUT')

			<div class="row justify-content-center">
                <div class="col-md-3 mb-4">
                    <label class="input-group mb-2 text-success" for="appName">{{ __('general.App_Name') }}</label>
                    <input type="text" name="appname" id="appName" value="{{ $settings->appname }}" class="form-control" aria-label="appName" required="true">
                </div>

                <div class="col-md-3 mb-4">
				    <label class="input-group mb-2 text-success" for="AppMaintenance">
				        {{ __('general.App_Maintenance_Mode') }}
				    </label>
				    @if(Auth::user()->roleid == 'Admin')
				    <select class="form-select" name="appstatus" id="AppMaintenance" required>
                        @php
                            $status1 = ['Enabled', 'Disabled'];
                        @endphp
                        @foreach ($status1 as $status)
                            <option value="{{ $status }}" {{ $settings->appstatus === $status ? 'selected' : '' }}>
                                {{ __('general.' .$status) }}
                            </option>
                        @endforeach            
                    </select>
                    @else
                    	<input type="text" name="appstatus" id="AppMaintenance" value="{{ $settings->appstatus }}" class="form-control" aria-label="AppMaintenance" readonly>
                    @endif
				</div>
            </div>
				<input type="submit" class="btn btn-sm btn-success" name="submit" value="{{ __('general.Submit') }}">
			</form>			
		</div>
	</div>
</div>

@include('settings.logo')
@include('settings.favicon')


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