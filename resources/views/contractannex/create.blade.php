@extends('layouts.app')

@section('content')

<title>{{ __('general.Contract_Annex') }}</title>

@if(Auth::user()->roleid == 'Admin' OR Auth::user()->roleid == 'HR')

<form enctype="multipart/form-data" method="POST" action="{{ route('contractannex.store') }}">
@csrf

<div class="text-center text-light fs-4 mb-4">{{ __('general.Contract_Annex') }} | {{ __('general.Create') }}</div><hr>

	<div class="shadow p-2 mt-2 bg-body-tertiary rounded">
		<div class="row">

			<div class="col-md-6 mb-3">
				<label class="form-label" for="contractID">{{ __('general.Contract') }}</label>
				<select class="form-select" name="contract_id" id="contractID" aria-label="contractID" required>
					<option value="" disabled selected>{{ __('general.Placeholder') }}</option>
					@foreach($contracts as $contract) <option value="{{ $contract->id }}">{{ $contract->employee->name }} - {{ $contract->contract_number }}</option>@endforeach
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
				<label class="form-label" for="contractannexeStatus">{{ __('general.Status') }}</label>
		        <select class="form-select" name="status" id="contractannexeStatus" aria-label="contractannexeStatus" required>
					<option value="" disabled selected>{{ __('general.Placeholder') }}</option>
					<option value="{{ __('Active') }}">{{ __('general.Active') }}</option>
					<option value="{{ __('Inactive') }}">{{ __('general.Inactive') }}</option>
		        </select>
			</div>

			<div class="col-md-2 mb-3">
				<label class="form-label" for="userSalary">{{ __('general.Salary') }}</label>
				<input type="number" min="0" step="0.01" name="base_salary" value="{{ old('base_salary') }}" id="userSalary" class="form-control" aria-label="userSalary" required>
			</div>

			<div class="col-md-2 mb-3">
				<label class="form-label" for="currencyID">{{ __('general.Currency') }}</label>
				<input type="text" name="currency_id" value="{{ $currency->currencyname ?? '' }}" id="currencyID" class="form-control" aria-label="currencyID" readonly>
				<input type="hidden" name="currency_id" value="{{ old('currency', $currency->id ?? '') }}">
			</div>

			<div class="col-md-2 mb-3">
				<label class="form-label" for="hoursPerDay">{{ __('general.Hours_Per_Day') }}</label>
				<input type="number" min="0" name="hours_per_day" value="{{ old('hours_per_day') }}" id="hoursPerDay" class="form-control" aria-label="hoursPerDay" placeholder="8" required>
			</div>

			<div class="col-md-2 mb-3">
				<label class="form-label" for="contractVacation">{{ __('general.Vacation') }}</label>
				<input type="number" min="0" name="vacation" value="{{ old('vacation') }}" id="contractVacation" class="form-control" aria-label="contractVacation" required>
			</div>

			<div class="col-md-2 mb-3">
				<label class="form-label" for="contractPersonCare">{{ __('general.Person_Care') }}</label>
				<input type="number" min="0" name="pers_care" value="{{ old('pers_care') }}" id="contractPersonCare" class="form-control" aria-label="contractPersonCare" required>
			</div>
			
        	<div class="col-md-2 mb-3">
				<label class="form-label" for="contractChildStudy">{{ __('general.Child_Study') }}</label>
				<input type="number" min="0" name="child_study" value="{{ old('child_study') }}" id="contractChildStudy" class="form-control" aria-label="contractChildStudy" required>
			</div>

			<div class="col-md-2 mb-3">
				<label class="form-label" for="increasedFidelity">{{ __('general.Bonus_Fidelity') }} (%)</label>
				<input type="number" min="0" name="fidelity" value="{{ old('fidelity') }}" id="increasedFidelity" class="form-control" aria-label="increasedFidelity" placeholder="" required>
			</div>

			<div class="col-md-2 mb-3">
				<label class="form-label" for="increasedTransport">{{ __('general.Bonus_Transport') }}</label>
				<input type="number" min="0" name="transport" value="{{ old('transport') }}" id="increasedTransport" class="form-control" aria-label="increasedTransport" placeholder="" required>
			</div>

		</div>

		<input type="submit" class="btn btn-sm btn-success" name="submit" value="{{ __('general.Submit') }}">
		<a href="{{ route('contractannex.index') }}" class="btn btn-sm btn-danger">{{ __('general.Cancel') }}</a>
	</div>

</form>

@else
	<div class="badge bg-dark col-md-12" style="height: 2rem;">
		<h6>{{ __('general.Forbiden_Page_Access_User') }}</h6>
	</div>
@endif

@stop