@extends('layouts.app')

@section('content')

<title>{{ __('general.Setting') }}</title>

@if(Auth::user()->roleid == 'Admin' OR Auth::user()->roleid == 'HR')

<div class="fs-4">{{ __('general.Settings') }}</div><hr>

@include('settings.artisancommands')

<div class="row text-center justify-content-center">
    <div class="col-12">
    	<div class="card p-4 mb-4">
			<form enctype="multipart/form-data" method="POST" action="{{ route('setting.update', $setting->id) }}">
				@csrf
				@method('PUT')

			<div class="row justify-content-center">
				<div class="col-md-6">
					<div class="row">
						<div class="col-md-6 mb-4">
		                	<div class="card text-start text-success p-2">
			                    <label class="input-group mb-2" for="appName">{{ __('general.App_Name') }}</label>
			                    <input type="text" name="appname" id="appName" value="{{ $setting->appname }}" class="form-control" aria-label="appName" required="true">
					        </div>
					    </div>

						<div class="col-md-6 mb-4">
	                		<div class="card text-start text-success p-2">
							    <label class="input-group mb-2 text-success" for="AppMaintenance">
							        {{ __('general.App_Maintenance_Mode') }}
							    </label>
							    @if(Auth::user()->roleid == 'Admin')
							    <select class="form-select" name="appstatus" id="AppMaintenance" required>
			                        @php
			                            $status1 = ['Enabled', 'Disabled'];
			                        @endphp
			                        @foreach ($status1 as $status)
			                            <option value="{{ $status }}" {{ $setting->appstatus === $status ? 'selected' : '' }}>
			                                {{ __('general.' .$status) }}
			                            </option>
			                        @endforeach            
			                    </select>
			                    @else
			                    	<input type="text" name="appstatus" id="AppMaintenance" value="{{ $setting->appstatus }}" class="form-control" aria-label="AppMaintenance" readonly>
			                    @endif
				            </div>
				        </div>
				    </div>
				</div>

				<div class="col-md-6">
					<div class="row">
						<div class="col-md-6 mb-4">
			            	<div class="card text-start text-success p-2">
		                        <label class="input-group mb-2" for="imgHeight">{{ __('general.Logo_Height_(px)') }}</label>
		                        <input type="text" name="imgheight" value="{{ $setting->imgheight }}" id="imgHeight" class="form-control" aria-label="imgHeight">
			                </div>
			            </div>

		        		<div class="col-md-6 mb-4">
		            		<div class="card text-start text-success p-2">
		                        <label class="input-group mb-2" for="imgWidth">{{ __('general.Logo_Width_(px)') }}</label>
		                        <input type="text" name="imgwidth" value="{{ $setting->imgwidth }}" id="imgWidth" class="form-control" aria-label="imgWidth">
		                    </div>
		                </div>
		            </div>
				</div>
            </div>
				<input type="submit" class="btn btn-sm btn-success" name="submit" value="{{ __('general.Submit') }}">
			</form>			
		</div>
	</div>
</div>

@include('settings.accordion')


@else
	<div class="badge bg-dark col-md-12" style="height: 2rem;">
		<h6>{{ __('general.Forbiden_Page_Access_User') }}</h6>
	</div>
@endif

@stop

@section('javascripts')
<!-- Check the License -->
    <script>
        const currentLocale = "{{ app()->getLocale() }}"; // Blade passes Laravel's current locale

        document.getElementById('check-license-btn').addEventListener('click', function () {
            fetch("{{ route('license.check') }}")
            // console.log(window.location.pathname)
                .then(res => res.json().then(data => ({ status: res.status, body: data })))
                .then(({ status, body }) => {
                    const el = document.getElementById('license-result');

                    // Format date if available
                    const formatDate = (dateStr) => {
                        try {
                            const date = new Date(dateStr);
                            return new Intl.DateTimeFormat(currentLocale, {
                                year: 'numeric',
                                month: 'long',
                                day: 'numeric'
                            }).format(date);
                        } catch (e) {
                            return dateStr;
                        }
                    };

                    if (status === 200 && body.status === 'Active') {
                        let message = `<span class="text-success">${body.message ?? '✅ {!! __('messages.license_active') !!}'}</span>`;

                        if (body.expired) {
                            message = `<span class="text-danger">{!! __('messages.license_expired') !!} ${formatDate(body.end_date)}</span>`;
                        } else if (body.expiring_soon) {
                            message += `<br><span class="text-warning">{!! __('messages.license_expire_soon') !!}: ${formatDate(body.end_date)}</span>`;
                        } else if (body.end_date) {
                            message += `<br>{!! __('messages.license_valid_until') !!}: ${formatDate(body.end_date)}`;
                        }

                        el.innerHTML = message;
                    } else if (status === 404 && body.status === 'Inactive') {
                        el.innerHTML = `<span class="text-danger">${body.message ?? '{!! __('messages.license_invalid') !!}'}</span>`;
                    } else {
                        el.innerHTML = `<span class="text-danger">${body.message ?? '{!! __('messages.license_server_error') !!}'}</span>`;
                    }
                })
                .catch(() => {
                    document.getElementById('license-result').innerHTML =
                        `<span class="text-danger">{!! __('messages.license_error') !!}</span>`;
                });
        });
    </script>
@endsection