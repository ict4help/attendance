@extends('layouts.app')

@section('title', __('Deduction | Create'))

@section('content')

@if(Auth::user()->roleid == 'Admin' OR Auth::user()->roleid == 'HR')

<form enctype="multipart/form-data" method="POST" action="{{ route('deduction.store') }}">
    @csrf
        
<div class="text-center text-light fs-4 mb-4">{{ __('general.Deduction') }}</div><hr>
    
    <div class="shadow p-2 mt-2 bg-body-tertiary rounded">
        <div class="row">

            <div class="col-md-3 mb-3">
                <label class="form-label" for="deductionDate">{{ __('general.Date') }} ({{ __('general.Select_Any_Date') }})</label>
                <input type="date" name="deduction_date" value="{{ old('deduction_date') }}" id="deductionAmount" class="form-control" aria-label="deductionAmount" required>
            </div>

            <div class="col-sm-3 mb-4">
                <label class="form-label" for="deductionName">{{ __('general.Name') }}</label>
                <input type="text" name="name" maxlength="45" id="deductionName" class="form-control" aria-label="deductionName" required placeholder="45 char.">
            </div>

            <div class="col-sm-2 mb-4">
                <label class="form-label" for="deductionCode">{{ __('general.Code') }}</label>
                <input type="text" name="deduction_code" maxlength="10" id="deductionCode" class="form-control" aria-label="deductionCode" pattern="^[A-Z0-9\s]+$" oninput="this.value = this.value.replace(/[^a-zA-Z0-9\s]/g, '').toUpperCase()" style="text-transform: uppercase;" required placeholder="10 char.">
            </div>            

            <div class="col-md-2 mb-3">
                <label class="form-label" for="deductionAmount">{{ __('general.Amount') }}</label>
                <input type="number" min="0" step="0.01" name="amount" value="{{ old('amount') }}" id="deductionAmount" class="form-control" aria-label="deductionAmount" required>
            </div>

            <div class="col-md-2 mb-3">
                <label class="form-label" for="calcType">{{ __('general.CalcType') }}</label>
                <select class="form-select" name="calc_type" id="calcType" aria-label="calcType" required>
                    <option value="" disabled selected>{{ __('general.Placeholder') }}</option>
                    <option value="{{ __('Fixed') }}">{{ __('general.Fixed') }}</option>
                    <option value="{{ __('Percentage') }}">{{ __('general.Percentage') }}</option>
                </select>
            </div>

            <div class="col-md-3 mb-3">
                <label class="form-label" for="isCAS">{{ __('general.CAS') }}</label>
                <select class="form-select" name="is_cas" id="isCAS" aria-label="isCAS" required>
                    <option value="" disabled selected>{{ __('general.Placeholder') }}</option>
                    <option value="{{ __('YES') }}">{{ __('general.YES') }}</option>
                    <option value="{{ __('NO') }}">{{ __('general.NO') }}</option>
                </select>
            </div>

            <div class="col-md-3 mb-3">
                <label class="form-label" for="isCASS">{{ __('general.CASS') }}</label>
                <select class="form-select" name="is_cass" id="isCASS" aria-label="isCASS" required>
                    <option value="" disabled selected>{{ __('general.Placeholder') }}</option>
                    <option value="{{ __('YES') }}">{{ __('general.YES') }}</option>
                    <option value="{{ __('NO') }}">{{ __('general.NO') }}</option>
                </select>
            </div>

            <div class="col-md-3 mb-3">
                <label class="form-label" for="isTaxable">{{ __('general.IsTaxable') }}</label>
                <select class="form-select" name="is_taxable" id="isTaxable" aria-label="isTaxable" required>
                    <option value="" disabled selected>{{ __('general.Placeholder') }}</option>
                    <option value="{{ __('YES') }}">{{ __('general.YES') }}</option>
                    <option value="{{ __('NO') }}">{{ __('general.NO') }}</option>
                </select>
            </div>

            <div class="col-md-3 mb-3">
                <label class="form-label" for="Status">{{ __('general.Status') }}</label>
                <select class="form-select" name="status" id="Status" aria-label="Status" required>
                    <option value="" disabled selected>{{ __('general.Placeholder') }}</option>
                    <option value="{{ __('Active') }}">{{ __('general.Active') }}</option>
                    <option value="{{ __('Inactive') }}">{{ __('general.Inactive') }}</option>
                </select>
            </div>           
        </div>

            <input type="submit" class="btn btn-sm btn-success" name="submit" value="{{ __('general.Submit') }}">
            <!-- <a href="{{ url()->previous() }}" class="btn btn-danger">{{ __('general.Cancel') }}</a> -->
            <a href="{{ route('deduction.index') }}" class="btn btn-sm btn-danger">{{ __('general.Cancel') }}</a>
    </div>

</form>

@else
    <div class="shadow p-2 mt-2 bg-body-secondary text-center rounded">
    {{ __('Forbiden access') }}
    </div>
@endif

@endsection

@section('javascript')

<script>
    ['deductionCode'].forEach(function(id) {
        document.getElementById(id).addEventListener('keypress', function(e) {
            if (e.key === ' ') {
                e.preventDefault();
            }
        });
    });
</script>

@endsection