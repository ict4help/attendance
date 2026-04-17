@extends('layouts.app')

@section('title', __('Earning | Edit'))

@section('content')

@if(Auth::user()->roleid == 'Admin' OR Auth::user()->roleid == 'HR')
        
    <div class="text-center text-light fs-4 mb-4">{{ __('general.Earning') }} | {{ __('general.View') }}
        <div class="text-warning fs-6 mt-2">{{ __('general.EarningType_Info') }}</div>
    </div><hr>
    
    <div class="shadow p-2 mt-2 bg-body-tertiary rounded">
        <div class="row">

            <div class="col-md-3 mb-3">
                <label class="form-label" for="empId">{{ __('general.Employee') }}</label>
                <select class="form-select" name="emp_id" id="empId" aria-label="empId" disabled>
                    <option value="" disabled selected>{{ __('general.Placeholder') }}</option>
                    @foreach($employees as $employee)
                        <option value="{{ $employee->id }}"
                            @if($employee->id == $earning->emp_id) selected @endif>
                            {{ $employee->name }} - {{ $employee->departments->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-3 mb-3">
                <label class="form-label" for="earningType">{{ __('general.Type') }}</label>
                <select class="form-select" name="type_id" id="earningType" aria-label="earningType" disabled>
                    <option value="" disabled selected>{{ __('general.Placeholder') }}</option>
                    @foreach($types as $type) <option value="{{ $type->id }}">{{ $type->name }}</option>@endforeach
                    @foreach($types as $type)
                        <option value="{{ $type->id }}"
                            @if($type->id == $earning->type_id) selected @endif>
                            {{ $type->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-3 mb-3">
                <label class="form-label" for="earningAmount">{{ __('general.Amount') }}</label>
                <input type="number" min="0" step="0.01" name="amount" value="{{ $earning->amount }}" id="earningAmount" class="form-control" aria-label="earningAmount" disabled>
            </div>

            <div class="col-md-3 mb-3">
                <label class="form-label" for="earningDate">{{ __('general.Date') }}</label>
                <input type="date" name="earning_date" value="{{ $earning->earning_date }}" id="earningAmount" class="form-control" aria-label="earningAmount" disabled>
            </div>            
        </div>
            <a href="{{ route('earning.index') }}" class="btn btn-sm btn-danger">{{ __('general.Cancel') }}</a>
    </div>

@else
    <div class="shadow p-2 mt-2 bg-body-secondary text-center rounded">
    {{ __('Forbiden access') }}
    </div>
@endif
@stop