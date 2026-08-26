@extends('layouts.app')

@section('content')

<title>{{ __('general.Contract') }}</title>

@if(Auth::user()->roleid == 'Admin' OR Auth::user()->roleid == 'HR')

<form enctype="multipart/form-data" method="POST" action="{{ route('contract.store') }}">
@csrf

<div class="text-center text-light fs-4 mb-4">{{ __('general.Contract') }} | {{ __('general.Create') }}</div><hr>

	<div class="shadow p-2 mt-2 bg-body-tertiary rounded">
		<div class="row">

			<div class="col-md-6 mb-3">
				<label class="form-label" for="empCode">{{ __('general.Employee') }}</label>
				<select class="form-select" name="emp_code" id="empCode" aria-label="empCode" required>
					<option value="" disabled selected>{{ __('general.Placeholder') }}</option>
					@foreach($employees as $employee) <option value="{{ $employee->usercode }}">{{ $employee->name }} - {{ $employee->departments->name }}</option>@endforeach
				</select>
			</div>

			<div class="col-md-3 mb-3">
				<label class="form-label" for="contractNumber">{{ __('general.Contract') }} {{ __('general.Number') }}</label>
				<input type="text" name="contract_number" value="{{ old('contract_number') }}" id="contractNumber" class="form-control" aria-label="contractNumber" required>
			</div>

			<div class="col-md-3 mb-3">
				<label class="form-label" for="contractType">{{ __('general.Type') }}</label>
		        <select class="form-select" name="contract_type" id="contractType" aria-label="contractType" required>
					<option value="" disabled selected>{{ __('general.Placeholder') }}</option>
					<option value="{{ __('Definite') }}">{{ __('general.Definite') }}</option>
					<option value="{{ __('Indefinite') }}">{{ __('general.Indefinite') }}</option>
		        </select>
			</div>

			<div class="col-md-4 mb-3">
				<label class="form-label" for="startDate">{{ __('general.Start_Date') }}</label>
				<input type="date" name="start_date" value="{{ old('start_date') }}" id="startDate" class="form-control" aria-label="startDate" required>
			</div>

			<div class="col-md-4 mb-3">
				<label class="form-label" for="endDate">{{ __('general.End_Date') }}</label>
				<input type="date" name="end_date" value="{{ old('end_date') }}" id="endDate" class="form-control" aria-label="endDate">
			</div>

			<div class="col-md-4 mb-3">
				<label class="form-label" for="contractStatus">{{ __('general.Status') }}</label>
		        <select class="form-select" name="status" id="contractStatus" aria-label="contractStatus" required>
					<option value="" disabled selected>{{ __('general.Placeholder') }}</option>
					<option value="{{ __('Active') }}">{{ __('general.Active') }}</option>
					<option value="{{ __('Inactive') }}">{{ __('general.Inactive') }}</option>
		        </select>
			</div>

			<div class="col-md-12 mb-3">
				<label class="form-label" for="contractNote">{{ __('general.Note') }}</label>
				<textarea name="note" value="{{ old('note') }}" rows="6" maxlength="150" id="contractNote" class="form-control" aria-label="contractNote" placeholder="150 char."></textarea>
			</div>

		</div>

		<input type="submit" class="btn btn-sm btn-success" name="submit" value="{{ __('general.Submit') }}">
		<a href="{{ route('contract.index') }}" class="btn btn-sm btn-danger">{{ __('general.Cancel') }}</a>
	</div>

</form>

@else
	<div class="badge bg-dark col-md-12" style="height: 2rem;">
		<h6>{{ __('general.Forbiden_Page_Access_User') }}</h6>
	</div>
@endif

@stop