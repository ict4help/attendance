@extends('layouts.app')

@section('title', __('PayrollSetting | View'))

@section('content')

@if(Auth::user()->roleid == 'Admin' OR Auth::user()->roleid == 'HR')

    <div class="text-center text-light fs-4 mb-4">
        {{ __('general.PayrollSetting') }}
    </div><hr>

    <div class="shadow p-2 mt-2 bg-body-tertiary rounded">        
        <div class="row">
            <div class="col-md-4 mb-3">
                <label class="input-group mb-1" for="payrollsettingDate">{{ __('general.Date') }}</label>
                <input type="date" name="setting_date" value="{{ $payrollsetting->setting_date }}" id="payrollsettingDate" class="form-control" aria-label="payrollsettingDate" disabled>
            </div>

            <div class="col-md-4 mb-3">
                <label class="input-group mb-1" for="payrollsettingCAS">{{ __('general.CAS') }} (%)</label>
                <input type="number" min="0" step="0.01" name="cas" value="{{ $payrollsetting->cas }}" id="payrollsettingCAS" class="form-control" aria-label="payrollsettingCAS" disabled placeholder="25">
            </div>

            <div class="col-md-4 mb-3">
                <label class="input-group mb-1" for="payrollsettingCASS">{{ __('general.CASS') }} (%)</label>
                <input type="number" min="0" step="0.01" name="cass" value="{{ $payrollsetting->cass }}" id="payrollsettingCASS" class="form-control" aria-label="payrollsettingCASS" disabled placeholder="10">
            </div>

            <div class="col-md-4 mb-3">
                <label class="input-group mb-1" for="payrollsettingTAX">{{ __('general.TAX') }} (%)</label>
                <input type="number" min="0" step="0.01" name="tax" value="{{ $payrollsetting->tax }}" id="payrollsettingTAX" class="form-control" aria-label="payrollsettingTAX" disabled placeholder="10">
            </div>

            <div class="col-md-4 mb-3">
                <label class="input-group mb-1" for="payrollsettingBaseSalary">{{ __('general.Min_Salary') }}</label>
                <input type="number" min="0" name="base_salary" value="{{ $payrollsetting->base_salary }}" id="payrollsettingBaseSalary" class="form-control" aria-label="payrollsettingBaseSalary" disabled>
            </div>

            <div class="col-md-4 mb-3">
                <label class="input-group mb-1" for="payrollsettingMealTicket">{{ __('general.Meal_Ticket') }} ({{ __('general.Value') }})</label>
                <input type="number" min="0" name="meal_ticket" value="{{ $payrollsetting->meal_ticket }}" id="payrollsettingMealTicket" class="form-control" aria-label="payrollsettingMealTicket" disabled>
            </div>

            <div class="col-md-4 mb-3">
                <label class="input-group mb-1" for="payrollsettingGiftTicket">{{ __('general.Gift_Ticket') }} ({{ __('general.Value') }})</label>
                <input type="number" min="0" name="gift_ticket" value="{{ $payrollsetting->gift_ticket }}" id="payrollsettingGiftTicket" class="form-control" aria-label="payrollsettingGiftTicket" disabled>
            </div>

            <div class="col-md-4 mb-3">
                <label class="input-group mb-1" for="payrollSalaryAdvance">{{ __('general.Salary') }} {{ __('general.Advance') }} (%)</label>
                <input type="number" min="0" name="salary_advance" value="{{ $payrollsetting->salary_advance }}" id="payrollSalaryAdvance" class="form-control" aria-label="payrollSalaryAdvance" disabled>
            </div>

            <div class="col-md-2 mb-3">
                <label class="input-group mb-1" for="payrollUderYearsOld">{{ __('general.Under_Years_Old_Long') }}  ({{ __('general.Value') }})</label>
                <input type="number" min="0" name="is_under_years" value="{{ $payrollsetting->is_under_years }}" id="payrollUderYearsOld" class="form-control" aria-label="payrollUderYearsOld" disabled placeholder="26">
            </div>

            <div class="col-md-2 mb-3">
                <label class="input-group mb-1" for="payrollUderYearsTax">{{ __('general.Under_Years_Tax_Long') }}  (%)</label>
                <input type="number" min="0" name="under_years_tax" value="{{ $payrollsetting->under_years_tax }}" id="payrollUderYearsTax" class="form-control" aria-label="payrollUderYearsTax" disabled placeholder="15">
            </div>

            <div class="col-md-4 mb-3">
                <label class="form-label" for="payrollStatus">{{ __('general.Status') }}</label>
                <select class="form-select" name="status" id="payrollStatus" aria-label="payrollStatus" disabled>
                    <option value="" disabled selected>{{ __('general.Placeholder') }}</option>
                    @php
                        $status2 = ['Active', 'Inactive'];
                    @endphp
                    @foreach ($status2 as $status1)
                        <option value="{{ $status1 }}" {{ $payrollsetting->status === $status1 ? 'selected' : '' }}>
                            {{ __('general.' . $status1) }}
                        </option>
                    @endforeach            
                </select>
            </div>
        </div>

            <input type="submit" class="btn btn-sm btn-success" name="submit" value="{{ __('Submit') }}">
            <!-- <a href="{{ url()->previous() }}" class="btn btn-danger">Cancel</a> -->
            <a href="{{ route('payrollsetting.index') }}" class="btn btn-sm btn-danger">Cancel</a>

    </div>
@else
    <div class="shadow p-2 mt-2 bg-body-secondary text-center rounded">
    {{ __('Forbiden access') }}
    </div>
@endif
@stop