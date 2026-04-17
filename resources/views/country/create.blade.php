@extends('layouts.app')

@section('title', __('Country | Create'))

@section('content')

@if(Auth::user()->roleid == 'Admin' OR Auth::user()->roleid == 'HR')

<form enctype="multipart/form-data" method="POST" action="{{ route('country.store') }}">
    @csrf
        
<div class="text-center text-light fs-4 mb-4">{{ __('general.Country') }} | {{ __('general.Create') }}</div><hr>
    
    <div class="shadow p-2 mt-2 bg-body-tertiary rounded">
        <div class="row">

            <div class="col-sm-6 col-md-4 mb-4">
                <label class="input-group mb-1" for="countryCodeShort">{{ __('general.Code_Short') }}</label>
                <input type="text" name="countrycodeshort" maxlength="2" id="countryCodeShort" class="form-control" aria-label="countryCodeShort" required="true" placeholder="US">
            </div>

            <div class="col-sm-6 col-md-4 mb-4">
                <label class="input-group mb-1" for="countryCodeLong">{{ __('general.Code_Long') }}</label>
                <input type="text" name="countrycodelong" maxlength="3" id="countryCodeLong" class="form-control" aria-label="countryCodeLong" required="true" placeholder="USA">
            </div>

            <div class="col-sm-6 col-md-4 mb-4">
                <label class="input-group mb-1" for="shortName">{{ __('general.Short_Name') }}</label>
                <input type="text" name="shortname" maxlength="45" id="shortName" class="form-control" aria-label="shortName" required="true" placeholder="United States">
            </div>

            <div class="col-sm-6 col-md-4 mb-4">
                <label class="input-group mb-1" for="longName">{{ __('general.Long_Name') }}</label>
                <input type="text" name="longname" maxlength="80" id="longName" class="form-control" aria-label="longName" required="true" placeholder="United States of America">
            </div>

            <div class="col-sm-6 col-md-4 mb-4">
                <label class="input-group mb-1" for="codeCaen">{{ __('general.Code_CAEN') }}</label>
                <input type="text" name="codecaen" maxlength="4" id="codeCaen" class="form-control" aria-label="codeCaen" required="true" placeholder="840">
            </div>

            <div class="col-sm-6 col-md-4 mb-4">
                <label class="input-group mb-1" for="phoneCode">{{ __('general.Phone_Prefix') }}</label>
                <input type="text" name="phonecode" maxlength="8" id="phoneCode" class="form-control" aria-label="phoneCode" required="true" placeholder="253">
            </div>

            <div class="col-sm-6 col-md-4 mb-4">
                <label class="input-group mb-1" for="urlSuffix">{{ __('general.URL_Suffix') }}</label>
                <input type="text" name="urlsuffix" maxlength="5" id="urlSuffix" class="form-control" aria-label="urlSuffix" required="true" placeholder=".us - NONE">
            </div>

            <div class="col-sm-6 col-md-4 mb-4">
                <label class="input-group mb-1" for="statusCountry">{{ __('general.Status') }}</label>
                <select class="form-select" name="status" id="statusCountry" aria-label="statusCountry" required="true">
                    <option value="" disabled selected>{{ __('Select an option...') }}</option>
                    <option value="Active">{{ __('general.Active') }}</option>
                    <option value="Inactive">{{ __('general.Inactive') }}</option>
                </select>
            </div>

        </div>

            <input type="submit" class="btn btn-sm btn-success" name="submit" value="{{ __('general.Submit') }}">
            <!-- <a href="{{ url()->previous() }}" class="btn btn-danger">{{ __('general.Cancel') }}</a> -->
            <a href="{{ route('country.index') }}" class="btn btn-sm btn-danger">{{ __('general.Cancel') }}</a>
    </div>

</form>

@else
    <div class="shadow p-2 mt-2 bg-body-secondary text-center rounded">
    {{ __('Forbiden access') }}
    </div>
@endif
@stop