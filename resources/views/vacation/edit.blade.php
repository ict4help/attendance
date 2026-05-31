@extends('layouts.app')

@section('title', __('Vacation | Edit'))

@section('content')

@if(Auth::user()->roleid == 'Admin' OR Auth::user()->roleid == 'HR')

<form enctype="multipart/form-data" method="POST" action="{{ route('vacation.update', $vacation->id) }}">
    @csrf
    @method('PUT')
        
    <div class="text-center text-light fs-4 mb-4">
        {{ __('general.Vacation') }} | {{ __('general.Edit') }}
    </div><hr>
    
    <div class="shadow p-2 mt-2 bg-body-tertiary rounded">
        <div class="row">

            <div class="col-md-4 mb-3">
                <label class="form-label" for="empCode">{{ __('general.Employee') }}</label>
                <select class="form-select" name="emp_code" id="empCode" aria-label="empCode" required>
                    <option value="" disabled selected>{{ __('general.Placeholder') }}</option>
                    @foreach($employees as $employee)
                        <option value="{{ $employee->usercode }}"
                            @if($employee->id == $vacation->emp_code) selected @endif>
                            {{ $employee->name }} - {{ $employee->departments->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-4 mb-3">
                <label class="form-label" for="vacationDays">{{ __('general.Days') }}</label>
                <input type="number" min="0" name="days" value="{{ $vacation->days }}" id="vacationDays" class="form-control" aria-label="vacationDays" required>
            </div>            

            <div class="col-md-4 mb-3">
                <label class="form-label" for="vacationDate">{{ __('general.Date') }} ({{ __('general.Select_Any_Date') }})</label>
                <input type="date" name="vacation_date" value="{{ $vacation->vacation_date }}" id="vacationAmount" class="form-control" aria-label="vacationAmount" required>
            </div>
        </div>

            <input type="submit" class="btn btn-sm btn-success" name="submit" value="{{ __('general.Submit') }}">
            <!-- <a href="{{ url()->previous() }}" class="btn btn-danger">{{ __('general.Cancel') }}</a> -->
            <a href="{{ route('vacation.index') }}" class="btn btn-sm btn-danger">{{ __('general.Cancel') }}</a>
    </div>

</form>

@else
    <div class="shadow p-2 mt-2 bg-body-secondary text-center rounded">
    {{ __('Forbiden access') }}
    </div>
@endif
@stop