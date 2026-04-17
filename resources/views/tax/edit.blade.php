@extends('layouts.app')

@section('title', __('Tax | Edit'))

@section('content')

@if(Auth::user()->roleid == 'Admin' OR Auth::user()->roleid == 'HR')

<form enctype="multipart/form-data" method="POST" action="{{ route('tax.update', $tax->id) }}">
    @csrf
    @method('PUT')
        
<div class="text-center text-light fs-4 mb-4">{{ __('general.Tax') }}</div><hr>
    
    <div class="shadow p-2 mt-2 bg-body-tertiary rounded">
        <div class="row">

            <div class="col-md-3 mb-3">
                <label class="form-label" for="empId">{{ __('general.Employee') }}</label>
                <select class="form-select" name="emp_id" id="empId" aria-label="empId" required>
                    <option value="" disabled selected>{{ __('general.Placeholder') }}</option>
                    <option value="" disabled selected>{{ __('general.Placeholder') }}</option>
                    @foreach($employees as $employee)
                        <option value="{{ $employee->id }}"
                            @if($employee->id == $tax->emp_id) selected @endif>
                            {{ $employee->name }} - {{ $employee->departments->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-3 mb-3">
                <label class="form-label" for="taxType">{{ __('general.Type') }}</label>
                <select class="form-select" name="type_id" id="taxType" aria-label="taxType" required>
                    <option value="" disabled selected>{{ __('general.Placeholder') }}</option>
                    @foreach($types as $type) <option value="{{ $type->id }}">{{ $type->name }}</option>@endforeach
                    @foreach($types as $type)
                        <option value="{{ $type->id }}"
                            @if($type->id == $tax->type_id) selected @endif>
                            {{ $type->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-3 mb-3">
                <label class="form-label" for="taxAmount">{{ __('general.Amount') }}</label>
                <input type="number" min="0" step="0.01" name="amount" value="{{ $tax->amount }}" id="taxAmount" class="form-control" aria-label="taxAmount" required>
            </div>

            <div class="col-md-3 mb-3">
                <label class="form-label" for="taxDate">{{ __('general.Date') }}</label>
                <input type="date" name="tax_date" value="{{ $tax->tax_date }}" id="taxAmount" class="form-control" aria-label="taxAmount" required>
            </div>            
        </div>

            <input type="submit" class="btn btn-sm btn-success" name="submit" value="{{ __('general.Submit') }}">
            <!-- <a href="{{ url()->previous() }}" class="btn btn-danger">{{ __('general.Cancel') }}</a> -->
            <a href="{{ route('tax.index') }}" class="btn btn-sm btn-danger">{{ __('general.Cancel') }}</a>
    </div>

</form>

@else
    <div class="shadow p-2 mt-2 bg-body-secondary text-center rounded">
    {{ __('Forbiden access') }}
    </div>
@endif
@stop