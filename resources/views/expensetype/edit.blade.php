@extends('layouts.app')

@section('title', __('ExpenseType | Create'))

@section('content')

@if(Auth::user()->roleid == 'Admin' OR Auth::user()->roleid == 'HR')

<form enctype="multipart/form-data" method="POST" action="{{ route('expensetype.update', $expensetype->id) }}">
    @csrf
    @method('PUT')
        
    <div class="text-center text-light fs-4 mb-4">{{ __('general.ExpenseType') }} | {{ __('general.Edit') }} ({{ __('general.Expenses_HR_Dep_Only') }})
        <div class="text-warning fs-6 mt-2">{{ __('general.Expenses_No_Deductible') }}</div>
    </div><hr>
    
    <div class="shadow p-2 mt-2 bg-body-tertiary rounded">
        <div class="row">

            <div class="col-sm-8 mb-4">
                <label class="form-label" for="expenseTypeName">{{ __('general.Name') }}</label>
                <input type="text" name="name" value="{{ $expensetype->name }}" id="expenseTypeName" class="form-control" aria-label="expenseTypeName" required placeholder="{{ __('general.ExpenseType_Placeholder') }}">
            </div>

            <div class="col-md-4 mb-3">
                <label class="form-label" for="Status">{{ __('general.Status') }}</label>
                <select class="form-select" name="status" id="Status" aria-label="Status" required>
                    <option value="" disabled selected>{{ __('general.Placeholder') }}</option>
                    @php
                        $status2 = ['Active', 'Inactive'];
                    @endphp
                    @foreach ($status2 as $status1)
                        <option value="{{ $status1 }}" {{ $expensetype->status === $status1 ? 'selected' : '' }}>
                            {{ __('general.' . $status1) }}
                        </option>
                    @endforeach            
                </select>
            </div>

            <div class="col-sm-12 mb-2">
                <label class="input-group mb-1" for="expenseTypeNote">{{ __('general.Note') }}</label>
                <textarea type="textarea" name="note" id="expenseTypeNote" rows="4" class="form-control" aria-label="expenseTypeNote" placeholder="150 char." required>{{ $expensetype->note }}</textarea>
            </div>
        </div>

            <input type="submit" class="btn btn-sm btn-success" name="submit" value="{{ __('general.Submit') }}">
            <!-- <a href="{{ url()->previous() }}" class="btn btn-danger">{{ __('general.Cancel') }}</a> -->
            <a href="{{ route('expensetype.index') }}" class="btn btn-sm btn-danger">{{ __('general.Cancel') }}</a>
    </div>

</form>

@else
    <div class="shadow p-2 mt-2 bg-body-secondary text-center rounded">
    {{ __('Forbiden access') }}
    </div>
@endif
@stop