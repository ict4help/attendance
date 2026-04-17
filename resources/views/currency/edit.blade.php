@extends('layouts.app')

@section('title', __('Currency | Edit'))

@section('content')

@if(Auth::user()->roleid == 'Admin' OR Auth::user()->roleid == 'HR')

<form enctype="multipart/form-data" method="POST" action="{{ route('currency.update', $currency->id) }}">
    @csrf
    @method('PUT')
        
<div class="text-center text-light fs-4 mb-4">{{ __('general.Currency') }} | {{ __('general.Edit') }}</div><hr>
    
    <div class="shadow p-2 mt-2 bg-body-tertiary rounded">
        <div class="row">

            <div class="col-sm-6 col-md-4 mb-4">
                <label class="input-group mb-1" for="currencySymbol">{{ __('general.Currency_Symbol') }}</label>
                <input type="text" name="currencysymbol" value="{{ $currency->currencysymbol }}" id="currencySymbol" class="form-control" aria-label="currencySymbol" required placeholder="€">
            </div>

            <div class="col-sm-6 col-md-4 mb-4">
                <label class="input-group mb-1" for="currencyName">{{ __('general.Currency_Name') }}</label>
                <input type="text" name="currencyname" value="{{ $currency->currencyname }}" id="currencyName" class="form-control" aria-label="currencyName" required placeholder="">
            </div>

            <div class="col-sm-6 col-md-4 mb-4">
                <label class="input-group mb-1" for="statusCurrency">{{ __('general.Status') }}</label>
                <select class="form-select" name="status" id="statusCurrency" aria-label="statusCurrency" required>
                    @php
                        $status1 = ['Active', 'Inactive'];
                    @endphp
                    @foreach ($status1 as $status)
                        <option value="{{ $status }}" {{ $currency->status === $status ? 'selected' : '' }}>
                            {{ __('general.' . $status) }}
                        </option>
                    @endforeach            
                </select>
            </div>

        </div>

            <input type="submit" class="btn btn-sm btn-success" name="submit" value="{{ __('Submit') }}">
            <!-- <a href="{{ url()->previous() }}" class="btn btn-danger">Cancel</a> -->
            <a href="{{ route('currency.index') }}" class="btn btn-sm btn-danger">Cancel</a>
    </div>

</form>

@else
    <div class="shadow p-2 mt-2 bg-body-secondary text-center rounded">
    {{ __('Forbiden access') }}
    </div>
@endif
@stop