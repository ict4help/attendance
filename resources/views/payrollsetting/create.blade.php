@extends('layouts.app')

@section('title', __('PayrollSetting | Create'))

@section('content')

@if(Auth::user()->roleid == 'Admin' OR Auth::user()->roleid == 'HR')

<form enctype="multipart/form-data" method="POST" action="{{ route('payrollsetting.store') }}">
    @csrf

    <div class="text-center text-light fs-4 mb-4">
        {{ __('general.PayrollSetting') }}
    </div><hr>
    
    <div class="shadow p-2 mt-2 bg-body-tertiary rounded">
        <div class="shadow p-2 mt-2 bg-body-tertiary rounded">
            <div class="row">
                <div class="col-md-2 mb-3">
                    <label class="input-group mb-1" for="payrollsettingDate">{{ __('general.Date') }}</label>
                    <input type="date" name="setting_date" value="{{ old('setting_date') }}" id="payrollsettingDate" class="form-control" aria-label="payrollsettingDate" required>
                </div>

                <div class="col-md-2 mb-3">
                    <label class="input-group mb-1" for="payrollsettingCAS">{{ __('general.CAS') }} (%)</label>
                    <input type="number" min="0" step="0.01" name="cas" value="{{ old('cas') }}" id="payrollsettingCAS" class="form-control" aria-label="payrollsettingCAS" required placeholder="25">
                </div>

                <div class="col-md-2 mb-3">
                    <label class="input-group mb-1" for="payrollsettingCASS">{{ __('general.CASS') }} (%)</label>
                    <input type="number" min="0" step="0.01" name="cass" value="{{ old('cass') }}" id="payrollsettingCASS" class="form-control" aria-label="payrollsettingCASS" required placeholder="10">
                </div>

                <div class="col-md-2 mb-3">
                    <label class="input-group mb-1" for="payrollsettingpayroll">{{ __('general.TAX') }} (%)</label>
                    <input type="number" min="0" step="0.01" name="payroll" value="{{ old('payroll') }}" id="payrollsettingpayroll" class="form-control" aria-label="payrollsettingpayroll" required placeholder="10">
                </div>

                <div class="col-md-2 mb-3">
                    <label class="input-group mb-1" for="payrollsettingBaseSalary">{{ __('general.Min_Salary') }}</label>
                    <input type="number" min="0" name="base_salary" value="{{ old('base_salary') }}" id="payrollsettingBaseSalary" class="form-control" aria-label="payrollsettingBaseSalary" required>
                </div>

                <div class="col-md-2 mb-3">
                    <label class="input-group mb-1" for="payrollsettingMealTicket">{{ __('general.Meal_Ticket') }} ({{ __('general.Value') }})</label>
                    <input type="number" min="0" name="meal_ticket" value="{{ old('meal_ticket') }}" id="payrollsettingMealTicket" class="form-control" aria-label="payrollsettingMealTicket" required>
                </div>

                <div class="col-md-2 mb-3">
                    <label class="input-group mb-1" for="payrollsettingGiftTicket">{{ __('general.Gift_Ticket') }} ({{ __('general.Value') }})</label>
                    <input type="number" min="0" name="gift_ticket" value="{{ old('gift_ticket') }}" id="payrollsettingGiftTicket" class="form-control" aria-label="payrollsettingGiftTicket" required>
                </div>

                <div class="col-md-2 mb-3">
                    <label class="input-group mb-1" for="payrollSalaryAdvance">{{ __('general.Salary') }} {{ __('general.Advance') }} (%)</label>
                    <input type="number" min="0" name="salary_advance" value="{{ old('salary_advance') }}" id="payrollSalaryAdvance" class="form-control" aria-label="payrollSalaryAdvance" required>
                </div>

                <div class="col-md-2 mb-3">
                    <label class="input-group mb-1" for="payrollUderYearsOld">{{ __('general.Under_Years_Old_Long') }}  ({{ __('general.Value') }})</label>
                    <input type="number" min="0" name="is_under_years" value="{{ old('is_under_years') }}" id="payrollUderYearsOld" class="form-control" aria-label="payrollUderYearsOld" required placeholder="26">
                </div>

                <div class="col-md-2 mb-3">
                    <label class="input-group mb-1" for="payrollUderYearsTax">{{ __('general.Under_Years_Tax_Long') }}  (%)</label>
                    <input type="number" min="0" name="under_years_tax" value="{{ old('under_years_tax') }}" id="payrollUderYearsTax" class="form-control" aria-label="payrollUderYearsTax" required placeholder="15">
                </div>

                <div class="col-md-2 mb-3">
                    <label class="form-label" for="payrollStatus">{{ __('general.Status') }}</label>
                    <select class="form-select" name="status" id="payrollStatus" aria-label="payrollStatus" required>
                        <option value="" disabled selected>{{ __('general.Placeholder') }}</option>
                        <option value="{{ __('Active') }}">{{ __('general.Active') }}</option>
                        <option value="{{ __('Inactive') }}">{{ __('general.Inactive') }}</option>
                    </select>
                </div>
            </div>

                <input type="submit" class="btn btn-sm btn-success" name="submit" value="{{ __('Submit') }}">
                <!-- <a href="{{ url()->previous() }}" class="btn btn-danger">Cancel</a> -->
                <a href="{{ route('payrollsetting.index') }}" class="btn btn-sm btn-danger">Cancel</a>
        </div>
    </div>

</form>

@else
    <div class="shadow p-2 mt-2 bg-body-secondary text-center rounded">
    {{ __('Forbiden access') }}
    </div>
@endif
@stop