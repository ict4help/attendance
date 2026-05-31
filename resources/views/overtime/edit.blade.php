@extends('layouts.app')

@section('title', __('Overtime | Edit'))

@section('content')

@if(Auth::user()->roleid == 'Admin' OR Auth::user()->roleid == 'HR')

<form enctype="multipart/form-data" method="POST" action="{{ route('overtime.update', $overtime->id) }}">
    @csrf
    @method('PUT')
        
    <div class="text-center text-light fs-4 mb-4">
        {{ __('general.Overtime') }} | {{ __('general.Edit') }}
    </div><hr>
    
    <div class="shadow p-2 mt-2 bg-body-tertiary rounded">
        <div class="row">

            <div class="col-md-3 mb-3">
                <label class="form-label" for="empCode">{{ __('general.Employee') }}</label>
                <select class="form-select" name="emp_code" id="empCode" aria-label="empCode" required>
                    <option value="" disabled selected>{{ __('general.Placeholder') }}</option>
                    @foreach($employees as $employee)
                        <option value="{{ $employee->usercode }}"
                            @if($employee->usercode == $overtime->emp_code) selected @endif>
                            {{ $employee->name }} - {{ $employee->departments->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-3 mb-3">
                <label class="form-label" for="overtimeType">{{ __('general.Type') }}</label>
                <select class="form-select" name="type_id" id="overtimeType" aria-label="overtimeType" required>
                    <option value="" disabled selected>{{ __('general.Placeholder') }}</option>
                    @foreach($types as $type)
                        <option value="{{ $type->id }}"
                            @if($type->id == $overtime->type_id) selected @endif>
                            {{ $type->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-3 mb-3">
                <label class="form-label" for="overtimeHours">{{ __('general.Hours') }}</label>
                <input type="number" min="0" name="hours" value="{{ $overtime->hours }}" id="overtimeHours" class="form-control" aria-label="overtimeHours" required>
            </div>            

            <div class="col-md-3 mb-3">
                <label class="form-label" for="overtimeDate">{{ __('general.Date') }}</label>
                <input type="date" name="overtime_date" value="{{ $overtime->overtime_date }}" id="overtimeAmount" class="form-control" aria-label="overtimeAmount" required>
            </div>
        </div>

            <input type="submit" class="btn btn-sm btn-success" name="submit" value="{{ __('general.Submit') }}">
            <!-- <a href="{{ url()->previous() }}" class="btn btn-danger">{{ __('general.Cancel') }}</a> -->
            <a href="{{ route('overtime.index') }}" class="btn btn-sm btn-danger">{{ __('general.Cancel') }}</a>
    </div>

</form>

@else
    <div class="shadow p-2 mt-2 bg-body-secondary text-center rounded">
    {{ __('Forbiden access') }}
    </div>
@endif
@stop