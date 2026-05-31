@extends('layouts.app')

@section('content')

<title>{{ __('general.User') }}</title>

@if(Auth::User()->roleid == 'Admin' OR Auth::user()->roleid == 'HR')

<form enctype="multipart/form-data" method="POST" action="{{ route('user.update', $user->id) }}">
@csrf
@method('PUT')

	<div class="text-center text-light fs-4">{{ __('general.User_Edit') }}</div><hr>

	<div class="shadow p-2 mt-2 bg-body-tertiary rounded">
		<div class="row justify-content-center mb-2">
			<div class="col-sm-12 col-md-12 col-lg-6 col-xlg-6 text-center mb-2">User Details<hr>
	            <div class="border p-2 align-items-start">
	                <div class="row">
						<div class="col-md-8 mb-3">
							<div class="card shadow p-2 bg-body-tertiary rounded">
								<label class="input-group-text text-success" for="userName">{{ __('general.User_Name') }}</label>
								<input type="text" minlength="3" maxlength="45" name="name" value="{{ $user->name }}" id="userName" class="form-control" aria-label="userName" required>
							</div>
						</div>

						<div class="col-md-4 mb-3">
							<div class="card shadow p-2 bg-body-tertiary rounded">
								<label class="input-group-text text-success" for="userBirthday">{{ __('general.Birthday') }}</label>
								<input type="date" name="birthday" value="{{ $user->birthday }}" id="userBirthday" class="form-control" aria-label="userBirthday" required>
							</div>
						</div>

						<div class="col-md-4 mb-3">
							<div class="card shadow p-2 bg-body-tertiary rounded">
								<label class="input-group-text text-success" for="userCode">{{ __('general.User_Code') }}</label>
								<input type="text" minlength="3" maxlength="10" name="usercode" value="{{ $user->usercode }}" id="userCode" class="form-control" aria-label="userCode" required>
							</div>
						</div>

						<div class="col-md-4 mb-3">
							<div class="card shadow p-2 bg-body-tertiary rounded">
								<label class="input-group-text text-success" for="userEmail">{{ __('general.User_Email') }}</label>
								<input type="text" minlength="3" maxlength="45" name="email" value="{{ $user->email }}" id="userEmail" class="form-control" aria-label="userEmail" required>
								@if($errors->has('email'))<p class="help-block">{{ $errors->first('email') }}</p>@endif
							</div>
						</div>

						<div class="col-md-4 mb-3">
							<div class="card shadow p-2 bg-body-tertiary rounded">
								<label class="input-group-text text-success" for="userPassword">{{ __('general.User_Password') }}</label>
								<input type="password" name="password" minlength="6" maxlength="20" id="userPassword" class="form-control" aria-label="userPassword" autocomplete="new-password">
								@if($errors->has('password'))<p class="help-block">{{ $errors->first('password') }}</p>@endif
							</div>
						</div>

						<div class="col-md-4 mb-3">
							<div class="card shadow p-2 bg-body-tertiary rounded">
								<label class="input-group-text text-success" for="depId">{{ __('general.Department') }}</label>
								<select class="form-select" name="depid" id="depId" aria-label="depId" required>
									@foreach($departments as $department)
									<option value="{{ $department->id }}"
										@if($department->id == $user->depid) selected @endif>
										{{ $department->name }}
									</option>
									@endforeach
								</select>
							</div>
						</div>

						<div class="col-md-4 mb-3">
							<div class="card shadow p-2 bg-body-tertiary rounded">
								<label class="input-group-text text-success" for="userRole">{{ __('general.Role') }}</label>
								<select class="form-select" name="roleid" id="userRole" aria-label="userRole" required>
									@php
										$roles = ['HR', 'Manager', 'User'];
									@endphp
									@foreach ($roles as $role)
										<option value="{{ $role }}" {{ $user->roleid === $role ? 'selected' : '' }}>
											{{ __('general.' . $role) }}
										</option>
									@endforeach            
								</select>
							</div>
						</div>

						<div class="col-md-4 mb-3">
							<div class="card shadow p-2 bg-body-tertiary rounded">
								<label class="input-group-text text-success" for="status">{{ __('general.Status') }}</label>
								<select class="form-select" name="status" id="status" aria-label="status" required>
									@php
										$status2 = ['Enabled', 'Disabled'];
									@endphp
									@foreach ($status2 as $status1)
										<option value="{{ $status1 }}" {{ $user->status === $status1 ? 'selected' : '' }}>
											{{ __('general.' . $status1) }}
										</option>
									@endforeach            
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
								<input type="number" min="0" step="0.01" name="salary" value="{{ $user->salary }}" id="userSalary" class="form-control" aria-label="userSalary" required>
							</div>
						</div>

						<div class="col-md-4 mb-3">
							<div class="card shadow p-2 bg-body-tertiary rounded">
								<label class="input-group-text text-success" for="userVacation">{{ __('general.Vacation') }}</label>
								<input type="number" min="0" name="vacation" value="{{ $user->vacation }}" id="userVacation" class="form-control" aria-label="userVacation" required>
							</div>
						</div>

						<div class="col-md-4 mb-3">
							<div class="card shadow p-2 bg-body-tertiary rounded">
								<label class="input-group-text text-success" for="userPersonCare">{{ __('general.Person_Care') }}</label>
								<input type="number" min="0" name="pers_care" value="{{ $user->pers_care }}" id="userPersonCare" class="form-control" aria-label="userPersonCare" required>
							</div>
						</div>
						
	                	<div class="col-md-4 mb-3">
							<div class="card shadow p-2 bg-body-tertiary rounded">
								<label class="input-group-text text-success" for="userChildStudy">{{ __('general.Child_Study') }}</label>
								<input type="number" min="0" name="child_study" value="{{ $user->child_study }}" id="userChildStudy" class="form-control" aria-label="userChildStudy" required>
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