@extends('layouts.app')

@section('content')

<title>{{ __('general.Contract') }}</title>

@if(Auth::user()->roleid == 'Admin' OR Auth::user()->roleid == 'HR')

<form enctype="multipart/form-data" method="POST" action="{{ route('contract.update', $contract->id) }}">
    @csrf
    @method('PUT')

<div class="text-center text-light fs-4 mb-4">{{ __('general.Contract') }} | {{ __('general.Edit') }}</div><hr>

	<div class="shadow p-2 mt-2 bg-body-tertiary rounded">
		<div class="row">

			<div class="col-md-4 mb-3">
				<label class="form-label" for="empCode">{{ __('general.Employee') }}</label>
				<select class="form-select" name="emp_code" id="empCode" aria-label="empCode" required>
					<option value="" disabled selected>{{ __('general.Placeholder') }}</option>
					@foreach($employees as $employee)
		                <option value="{{ $employee->usercode }}"
		                    @if($employee->id == $contract->emp_code) selected @endif>
		                    {{ $employee->name }} - {{ $employee->departments->name }}
		                </option>
		            @endforeach
				</select>
			</div>

			<div class="col-md-4 mb-3">
				<label class="form-label" for="contractNumber">{{ __('general.Contract') }} {{ __('general.Number') }}</label>
				<input type="text" name="contract_number" value="{{ $contract->contract_number  }}" id="contractNumber" class="form-control" aria-label="contractNumber" required>
			</div>

			<div class="col-md-4 mb-3">
				<label class="form-label" for="contractType">{{ __('general.Type') }}</label>
		        <select class="form-select" name="contract_type" id="contractType" aria-label="contractType" required>
					@php
		                $type1 = ['Definite', 'Indefinite'];
		            @endphp
		            @foreach ($type1 as $type)
		                <option value="{{ $type }}" {{ $contract->contract_type === $type ? 'selected' : '' }}>
		                  {{ __('general.' . $type) }}
		                </option>
		            @endforeach
		        </select>
			</div>

			<div class="col-md-2 mb-3">
				<label class="form-label" for="startDate">{{ __('general.Start_Date') }}</label>
				<input type="date" name="start_date" value="{{ $contract->start_date  }}" id="startDate" class="form-control" aria-label="startDate" required>
			</div>

			<div class="col-md-2 mb-3">
				<label class="form-label" for="endDate">{{ __('general.End_Date') }}</label>
				<input type="date" name="end_date" value="{{ $contract->end_date  }}" id="endDate" class="form-control" aria-label="endDate">
			</div>

			<div class="col-md-2 mb-3">
				<label class="form-label" for="userSalary">{{ __('general.Salary') }}</label>
				<input type="number" min="0" step="0.01" name="base_salary" value="{{ $contract->base_salary }}" id="userSalary" class="form-control" aria-label="userSalary" required>
			</div>

			<div class="col-md-2 mb-3">
				<label class="form-label" for="contractCurrency">{{ __('general.Currency') }}</label>
				<input type="text" name="currency" value="{{ $currency->currencyname ?? '' }}" id="contractCurrency" class="form-control" aria-label="contractCurrency" readonly>
				<input type="hidden" name="currency" value="{{ old('currency', $currency->id ?? '') }}">
			</div>

			<div class="col-md-2 mb-3">
				<label class="form-label" for="hoursPerDay">{{ __('general.Hours_Per_Day') }}</label>
				<input type="number" min="0" name="hours_per_day" value="{{ $contract->hours_per_day }}" id="hoursPerDay" class="form-control" aria-label="hoursPerDay" placeholder="1.5" required>
			</div>

			<div class="col-md-2 mb-3">
				<label class="form-label" for="contractVacation">{{ __('general.Vacation') }}</label>
				<input type="number" min="0" name="vacation" value="{{ $contract->vacation }}" id="contractVacation" class="form-control" aria-label="contractVacation" required>
			</div>

			<div class="col-md-2 mb-3">
				<label class="form-label" for="contractPersonCare">{{ __('general.Person_Care') }}</label>
				<input type="number" min="0" name="pers_care" value="{{ $contract->pers_care }}" id="contractPersonCare" class="form-control" aria-label="contractPersonCare" required>
			</div>
			
        	<div class="col-md-2 mb-3">
				<label class="form-label" for="contractChildStudy">{{ __('general.Child_Study') }}</label>
				<input type="number" min="0" name="child_study" value="{{ $contract->child_study }}" id="contractChildStudy" class="form-control" aria-label="contractChildStudy" required>
			</div>

			<div class="col-md-2 mb-3">
				<label class="form-label" for="increasedFidelity">{{ __('general.Bonus_Fidelity') }} (%)</label>
				<input type="number" min="0" name="fidelity" value="{{ $contract->fidelity }}" id="increasedFidelity" class="form-control" aria-label="increasedFidelity" placeholder="" required>
			</div>

			<div class="col-md-2 mb-3">
				<label class="form-label" for="increasedTransport">{{ __('general.Bonus_Transport') }}</label>
				<input type="number" min="0" name="transport" value="{{ $contract->transport }}" id="increasedTransport" class="form-control" aria-label="increasedTransport" placeholder="" required>
			</div>

			<div class="col-md-2 mb-3">
				<label class="form-label" for="contractStatus">{{ __('general.Status') }}</label>
		        <select class="form-select" name="status" id="contractStatus" aria-label="contractStatus" required>
					@php
		                $status2 = ['Active', 'Inactive'];
		            @endphp
		            @foreach ($status2 as $status1)
		                <option value="{{ $status1 }}" {{ $contract->status === $status1 ? 'selected' : '' }}>
		                  {{ __('general.' . $status1) }}
		                </option>
		            @endforeach
		        </select>
			</div>

			<div class="col-md-12 mb-3">
				<label class="form-label" for="contractNote">{{ __('general.Note') }}</label>
				<textarea name="note" rows="6" maxlength="150" id="contractNote" class="form-control" aria-label="contractNote" placeholder="150 char.">{{ $contract->note  }}</textarea>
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