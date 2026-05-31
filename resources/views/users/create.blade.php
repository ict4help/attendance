@extends('layouts.app')

@section('content')

<title>{{ __('general.Users') }}</title>

@if(Auth::user()->roleid == 'Admin' OR Auth::user()->roleid == 'HR')

<form enctype="multipart/form-data" method="POST" action="{{ route('user.store') }}">
@csrf

	<div class="text-center text-light fs-4">{{ __('general.User_Create') }}</div><hr>

	<div class="shadow p-2 mt-2 bg-body-tertiary rounded">
		<div class="row justify-content-center mb-2">
			<div class="col-sm-12 col-md-12 col-lg-6 col-xlg-6 text-center mb-2">User Details<hr>
	            <div class="border p-2 align-items-start">
	                <div class="row">
						<div class="col-md-8 mb-3">
							<div class="card shadow p-2 bg-body-tertiary rounded">
								<label class="input-group-text text-success" for="userName">{{ __('general.User_Name') }}</label>
								<input type="text" minlength="4" maxlength="45" name="name" value="{{ old('name') }}" id="userName" class="form-control" aria-label="userName" required>
							</div>
						</div>

						<div class="col-md-4 mb-3">
							<div class="card shadow p-2 bg-body-tertiary rounded">
								<label class="input-group-text text-success" for="userBirthday">{{ __('general.Birthday') }}</label>
								<input type="date" name="birthday" value="{{ old('birthday') }}" id="userBirthday" class="form-control" aria-label="userBirthday" required>
							</div>
						</div>

						<div class="col-md-4 mb-3">
							<div class="card shadow p-2 bg-body-tertiary rounded">
								<label class="input-group-text text-success" for="userCode">{{ __('general.User_Code') }}</label>
								<input type="text" minlength="3" maxlength="10" name="usercode" value="{{ old('usercode') }}" id="userCode" class="form-control" aria-label="userCode" required>
							</div>
						</div>

						<div class="col-md-4 mb-3">
							<div class="card shadow p-2 bg-body-tertiary rounded">
								<label class="input-group-text text-success" for="userEmail">{{ __('general.User_Email') }}</label>
								<input type="text" minlength="3" maxlength="45" name="email" value="{{ old('email') }}" id="userEmail" class="form-control" aria-label="userEmail" required>
								@if($errors->has('email'))<p class="help-block">{{ $errors->first('email') }}</p>@endif
							</div>
						</div>

						<div class="col-md-4 mb-3">
							<div class="card shadow p-2 bg-body-tertiary rounded">
								<label class="input-group-text text-success" for="userPassword">{{ __('general.User_Password') }}</label>
								<input type="password" name="password" minlength="6" maxlength="20" id="userPassword" class="form-control" aria-label="userPassword" required>
								@if($errors->has('password'))<p class="help-block">{{ $errors->first('password') }}</p>@endif
							</div>
						</div>

						<div class="col-md-4 mb-3">
							<div class="card shadow p-2 bg-body-tertiary rounded">
								<label class="input-group-text text-success" for="depId">{{ __('general.Department') }}</label>
								<select class="form-select" name="depid" id="depId" aria-label="depId" required>
									<option value="" disabled selected>{{ __('general.Placeholder') }}</option>
									@foreach($departments as $department) <option value="{{ $department->id }}">{{ $department->name }}</option>@endforeach
								</select>
							</div>
						</div>

						<div class="col-md-4 mb-3">
							<div class="card shadow p-2 bg-body-tertiary rounded">
								<label class="input-group-text text-success" for="userRole">{{ __('general.Role') }}</label>
								<select class="form-select" name="roleid" id="userRole" aria-label="userRole" required>
									<option value="" disabled selected>{{ __('general.Placeholder') }}</option>
									<option value="{{ __('HR') }}">{{ __('general.HR') }}</option>
									<option value="{{ __('Manager') }}">{{ __('general.Manager') }}</option>
									<option value="{{ __('User') }}">{{ __('general.User') }}</option>
								</select>
							</div>
						</div>

						<div class="col-md-4 mb-3">
							<div class="card shadow p-2 bg-body-tertiary rounded">
								<label class="input-group-text text-success" for="status">{{ __('general.Status') }}</label>
								<select class="form-select" name="status" id="status" aria-label="status" required>
									<option value="" disabled selected>{{ __('general.Placeholder') }}</option>
									<option value="{{ __('Enabled') }}">{{ __('general.Enabled') }}</option>
									<option value="{{ __('Disabled') }}">{{ __('general.Disabled') }}</option>
								</select>
							</div>
						</div>						
					</div>
				</div>
	        </div>

	        <div class="col-sm-12 col-md-12 col-lg-6 col-xlg-6 text-center">Other Details<hr>
	            <div class="border p-2 align-items-start mb-2">
	                <div class="row">
	                	<div class="col-md-4 mb-3">
							<div class="card shadow p-2 bg-body-tertiary rounded">
								<label class="input-group-text text-success" for="userSalary">{{ __('general.Salary') }}</label>
								<input type="number" min="0" step="0.01" name="salary" value="{{ old('salary') }}" id="userSalary" class="form-control" aria-label="userSalary" required>
							</div>
						</div>
						
	                	<div class="col-md-4 mb-3">
							<div class="card shadow p-2 bg-body-tertiary rounded">
								<label class="input-group-text text-success" for="userVacation">{{ __('general.Vacation') }}</label>
								<input type="number" min="0" name="vacation" value="{{ old('vacation') }}" id="userVacation" class="form-control" aria-label="userVacation" required>
							</div>
						</div>

						<div class="col-md-4 mb-3">
							<div class="card shadow p-2 bg-body-tertiary rounded">
								<label class="input-group-text text-success" for="userPersonCare">{{ __('general.Person_Care') }}</label>
								<input type="number" min="0" name="pers_care" value="{{ old('pers_care') }}" id="userPersonCare" class="form-control" aria-label="userPersonCare" required>
							</div>
						</div>
						
	                	<div class="col-md-4 mb-3">
							<div class="card shadow p-2 bg-body-tertiary rounded">
								<label class="input-group-text text-success" for="userChildStudy">{{ __('general.Child_Study') }}</label>
								<input type="number" min="0" name="child_study" value="{{ old('child_study') }}" id="userChildStudy" class="form-control" aria-label="userChildStudy" required>
							</div>
						</div>
					</div>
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