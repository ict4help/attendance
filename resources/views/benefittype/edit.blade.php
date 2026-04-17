@extends('layouts.app')

@section('title', __('BenefitType | Create'))

@section('content')

@if(Auth::user()->roleid == 'Admin' OR Auth::user()->roleid == 'HR')

<form enctype="multipart/form-data" method="POST" action="{{ route('benefittype.update', $benefittype->id) }}">
    @csrf
    @method('PUT')
        
    <div class="text-center text-light fs-4 mb-4">{{ __('general.BenefitType') }} | {{ __('general.Edit') }} ({{ __('general.Expenses_HR_Dep_Only') }})
        <div class="text-warning fs-6 mt-2">{{ __('general.BenefitType_Info') }}</div>
    </div><hr>
    
    <div class="shadow p-2 mt-2 bg-body-tertiary rounded">
        <div class="row">

            <div class="col-sm-12 mb-4">
                <label class="form-label" for="benefittypeName">{{ __('general.Name') }}</label>
                <input type="text" name="name" value="{{ $benefittype->name }}" id="benefittypeName" class="form-control" aria-label="benefittypeName" required placeholder="{{ __('general.BenefitType_Placeholder') }}">
            </div>

            <div class="col-md-4 mb-3">
                <label class="form-label" for="isTaxable">{{ __('general.IsTaxable') }}</label>
                <select class="form-select" name="is_taxable" id="isTaxable" aria-label="isTaxable" required>
                    <option value="" disabled selected>{{ __('general.Placeholder') }}</option>
                    @php
                        $istaxables = ['YES', 'NO'];
                    @endphp
                    @foreach ($istaxables as $istaxable)
                        <option value="{{ $istaxable }}" {{ $benefittype->is_taxable === $istaxable ? 'selected' : '' }}>
                            {{ __('general.' . $istaxable) }}
                        </option>
                    @endforeach            
                </select>
            </div>

            <div class="col-md-4 mb-3">
                <label class="form-label" for="calcType">{{ __('general.CalcType') }}</label>
                <select class="form-select" name="calc_type" id="calcType" aria-label="calcType" required>
                    <option value="" disabled selected>{{ __('general.Placeholder') }}</option>
                    @php
                        $calctypes = ['Fixed', 'Percentage'];
                    @endphp
                    @foreach ($calctypes as $calctype)
                        <option value="{{ $calctype }}" {{ $benefittype->calc_type === $calctype ? 'selected' : '' }}>
                            {{ __('general.' . $calctype) }}
                        </option>
                    @endforeach            
                </select>
            </div>

            <div class="col-md-4 mb-3">
                <label class="form-label" for="Status">{{ __('general.Status') }}</label>
                <select class="form-select" name="status" id="Status" aria-label="Status" required>
                    <option value="" disabled selected>{{ __('general.Placeholder') }}</option>
                    @php
                        $status2 = ['Active', 'Inactive'];
                    @endphp
                    @foreach ($status2 as $status1)
                        <option value="{{ $status1 }}" {{ $benefittype->status === $status1 ? 'selected' : '' }}>
                            {{ __('general.' . $status1) }}
                        </option>
                    @endforeach            
                </select>
            </div>

            <div class="col-sm-12 mb-2">
                <label class="input-group mb-1" for="benefittypeNote">{{ __('general.Note') }}</label>
                <textarea type="textarea" name="note" id="benefittypeNote" rows="4" class="form-control" aria-label="benefittypeNote" placeholder="150 char." required>{{ $benefittype->note }}</textarea>
            </div>
        </div>

            <input type="submit" class="btn btn-sm btn-success" name="submit" value="{{ __('general.Submit') }}">
            <!-- <a href="{{ url()->previous() }}" class="btn btn-danger">{{ __('general.Cancel') }}</a> -->
            <a href="{{ route('benefittype.index') }}" class="btn btn-sm btn-danger">{{ __('general.Cancel') }}</a>
    </div>

</form>

@else
    <div class="shadow p-2 mt-2 bg-body-secondary text-center rounded">
    {{ __('Forbiden access') }}
    </div>
@endif
@stop