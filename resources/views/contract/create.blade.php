@extends('layouts.app')

@section('content')

<title>{{ __('general.Users') }}</title>

@if(Auth::user()->roleid == 'Admin' OR Auth::user()->roleid == 'HR')

<form enctype="multipart/form-data" method="POST" action="{{ route('contract.store') }}">
@csrf

<div class="text-center text-light fs-4 mb-4">{{ __('general.Contract') }} | {{ __('general.Create') }}</div><hr>

	<div class="shadow p-2 mt-2 bg-body-tertiary rounded">
		<div class="row">

			<div class="col-md-4 mb-3">
				<label class="form-label" for="empId">{{ __('general.Employee') }}</label>
				<select class="form-select" name="emp_id" id="empId" aria-label="empId" required>
					<option value="" disabled selected>{{ __('general.Placeholder') }}</option>
					@foreach($employees as $employee) <option value="{{ $employee->id }}">{{ $employee->name }} - {{ $employee->departments->name }}</option>@endforeach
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
					<option value="{{ __('Fixed') }}">{{ __('general.Fixed') }}</option>
					<option value="{{ __('Indefinite') }}">{{ __('general.Indefinite') }}</option>
		        </select>
			</div>

			<div class="col-md-2 mb-3">
				<label class="form-label" for="startDate">{{ __('general.Start_Date') }}</label>
				<input type="date" name="start_date" value="{{ old('start_date') }}" id="startDate" class="form-control" aria-label="startDate" required>
			</div>

			<div class="col-md-2 mb-3">
				<label class="form-label" for="endDate">{{ __('general.End_Date') }}</label>
				<input type="date" name="end_date" value="{{ old('end_date') }}" id="endDate" class="form-control" aria-label="endDate">
			</div>

			<div class="col-md-2 mb-3">
				<label class="form-label" for="userSalary">{{ __('general.Salary') }}</label>
				<input type="number" min="0" step="0.01" name="base_salary" value="{{ old('base_salary') }}" id="userSalary" class="form-control" aria-label="userSalary" required>
			</div>

			<div class="col-md-2 mb-3">
				<label class="form-label" for="contractCurrency">{{ __('general.Currency') }}</label>
				<input type="text" name="currency" value="{{ $currency->currencyname ?? '' }}" id="contractCurrency" class="form-control" aria-label="contractCurrency" readonly>
				<input type="hidden" name="currency" value="{{ old('currency', $currency->id ?? '') }}">
			</div>

			<div class="col-md-2 mb-3">
				<label class="form-label" for="payPerHour">{{ __('general.Pay_Per_Hour') }}</label>
				<input type="number" min="0" step="0.01" name="pay_per_hour" value="{{ old('pay_per_hour') }}" id="payPerHour" class="form-control" aria-label="payPerHour" required>
			</div>

			<div class="col-md-2 mb-3">
				<label class="form-label" for="overtimeRate">{{ __('general.Overtime_Rate') }}</label>
				<input type="number" min="0" step="0.01" name="overtime_rate" value="{{ old('overtime_rate') }}" id="overtimeRate" class="form-control" aria-label="overtimeRate" placeholder="1.5" required>
			</div>		

			<div class="col-md-2 mb-3">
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