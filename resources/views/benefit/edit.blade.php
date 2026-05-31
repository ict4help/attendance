@extends('layouts.app')

@section('title', __('Benefit | Edit'))

@section('content')

@if(Auth::user()->roleid == 'Admin' OR Auth::user()->roleid == 'HR')

<form enctype="multipart/form-data" method="POST" action="{{ route('benefit.update', $benefit->id) }}">
    @csrf
    @method('PUT')
        
    <div class="text-center text-light fs-4 mb-4">{{ __('general.Benefit') }} | {{ __('general.Edit') }}
        <div class="text-warning fs-6 mt-2">{{ __('general.Benefit_Info') }}</div>
    </div><hr>
    
    <div class="shadow p-2 mt-2 bg-body-tertiary rounded">
        <div class="row">

            <div class="col-md-3 mb-3">
                <label class="form-label" for="benefitDate">{{ __('general.Date') }} ({{ __('general.Select_Any_Date') }})</label>
                <input type="date" name="benefit_date" value="{{ $benefit->benefit_date }}" id="benefitAmount" class="form-control" aria-label="benefitAmount" required>
            </div>

            <div class="col-sm-3 mb-4">
                <label class="form-label" for="benefitName">{{ __('general.Name') }}</label>
                <input type="text" name="name" value="{{ $benefit->name }}" id="benefitName" class="form-control" aria-label="benefitName" required placeholder="{{ __('general.Benefit_Placeholder') }}">
            </div>

            <div class="col-sm-2 mb-4">
                <label class="form-label" for="benefitCode">{{ __('general.Code') }}</label>
                <input type="text" name="benefit_code" maxlength="10"  value="{{ $benefit->benefit_code }}" id="benefitCode" class="form-control" aria-label="benefitCode" pattern="^[A-Z0-9\s]+$" oninput="this.value = this.value.replace(/[^a-zA-Z0-9\s]/g, '').toUpperCase()" style="text-transform: uppercase;" readonly placeholder="10 char.">
            </div>             

            <div class="col-md-2 mb-3">
                <label class="form-label" for="benefitAmount">{{ __('general.Amount') }}</label>
                <input type="number" min="0" step="0.01" name="amount" value="{{ $benefit->amount }}" id="benefitAmount" class="form-control" aria-label="benefitAmount" required>
            </div>

            <div class="col-md-2 mb-3">
                <label class="form-label" for="calcType">{{ __('general.CalcType') }}</label>
                <select class="form-select" name="calc_type" id="calcType" aria-label="calcType" required>
                    <option value="" disabled selected>{{ __('general.Placeholder') }}</option>
                    @php
                        $calctypes = ['Fixed', 'Percentage'];
                    @endphp
                    @foreach ($calctypes as $calctype)
                        <option value="{{ $calctype }}" {{ $benefit->calc_type === $calctype ? 'selected' : '' }}>
                            {{ __('general.' . $calctype) }}
                        </option>
                    @endforeach            
                </select>
            </div>

            <div class="col-md-3 mb-3">
                <label class="form-label" for="isCAS">{{ __('general.CAS') }}</label>
                <select class="form-select" name="is_cas" id="isCAS" aria-label="isCAS" required>
                    <option value="" disabled selected>{{ __('general.Placeholder') }}</option>
                    @php
                        $iscas1 = ['YES', 'NO'];
                    @endphp
                    @foreach ($iscas1 as $iscas)
                        <option value="{{ $iscas }}" {{ $benefit->is_cas === $iscas ? 'selected' : '' }}>
                            {{ __('general.' . $iscas) }}
                        </option>
                    @endforeach            
                </select>
            </div>

            <div class="col-md-3 mb-3">
                <label class="form-label" for="isCASS">{{ __('general.CASS') }}</label>
                <select class="form-select" name="is_cass" id="isCAS" aria-label="isCAS" required>
                    <option value="" disabled selected>{{ __('general.Placeholder') }}</option>
                    @php
                        $iscass1 = ['YES', 'NO'];
                    @endphp
                    @foreach ($iscass1 as $iscass)
                        <option value="{{ $iscass }}" {{ $benefit->is_cass === $iscass ? 'selected' : '' }}>
                            {{ __('general.' . $iscass) }}
                        </option>
                    @endforeach            
                </select>
            </div>

            <div class="col-md-3 mb-3">
                <label class="form-label" for="isTaxable">{{ __('general.IsTaxable') }}</label>
                <select class="form-select" name="is_taxable" id="isTaxable" aria-label="isTaxable" required>
                    <option value="" disabled selected>{{ __('general.Placeholder') }}</option>
                    @php
                        $istaxables = ['YES', 'NO'];
                    @endphp
                    @foreach ($istaxables as $istaxable)
                        <option value="{{ $istaxable }}" {{ $benefit->is_taxable === $istaxable ? 'selected' : '' }}>
                            {{ __('general.' . $istaxable) }}
                        </option>
                    @endforeach            
                </select>
            </div>

            <div class="col-md-3 mb-3">
                <label class="form-label" for="Status">{{ __('general.Status') }}</label>
                <select class="form-select" name="status" id="Status" aria-label="Status" required>
                    <option value="" disabled selected>{{ __('general.Placeholder') }}</option>
                    @php
                        $status2 = ['Active', 'Inactive'];
                    @endphp
                    @foreach ($status2 as $status1)
                        <option value="{{ $status1 }}" {{ $benefit->status === $status1 ? 'selected' : '' }}>
                            {{ __('general.' . $status1) }}
                        </option>
                    @endforeach            
                </select>
            </div>                        
        </div>

            <input type="submit" class="btn btn-sm btn-success" name="submit" value="{{ __('general.Submit') }}">
            <!-- <a href="{{ url()->previous() }}" class="btn btn-danger">{{ __('general.Cancel') }}</a> -->
            <a href="{{ route('benefit.index') }}" class="btn btn-sm btn-danger">{{ __('general.Cancel') }}</a>
    </div>

</form>

@else
    <div class="shadow p-2 mt-2 bg-body-secondary text-center rounded">
    {{ __('Forbiden access') }}
    </div>
@endif
@stop