@extends('layouts.app')

@section('title', __('Company | Create'))

@section('content')

@if(Auth::user()->roleid == 'Admin' OR Auth::user()->roleid == 'HR')

<form enctype="multipart/form-data" method="POST" action="{{ route('company.store') }}">
    @csrf

    <div class="text-center text-light fs-4 mb-4">
        {{ __('general.Company') }} | {{ __('general.Create') }}
    </div><hr>

    <div class="shadow p-2 mt-2 bg-body-tertiary rounded">
        <div class="row">
            <div class="col-sm-12 col-md-12 col-lg-6 col-xlg-6 text-center mb-2">{{ __('general.Company') }} {{ __('general.Details') }}<hr>
                <div class="border p-2 align-items-start">
                    <div class="row">
                        <div class="col-sm-12 mb-4">
                            <label class="input-group mb-1" for="companyName">{{ __('general.Name') }}</label>
                            <input type="text" name="name" id="companyName" class="form-control" aria-label="companyName" placeholder="" required>
                        </div>

                        <div class="col-sm-6 col-md-6 mb-4">
                            <label class="input-group mb-1" for="vatNr">{{ __('general.VAT') }}</label>
                            <input type="text" name="vatnr" id="vatNr" class="form-control" aria-label="vatNr" placeholder="" required>
                        </div>

                        <div class="col-sm-6 col-md-6 mb-4">
                            <label class="input-group mb-1" for="cuiNr">{{ __('general.CUI') }}</label>
                            <input type="text" name="cuinr" id="cuiNr" class="form-control" aria-label="cuiNr" placeholder="" required>
                        </div>

                        <div class="col-sm-6 col-md-6 mb-4">
                            <label class="input-group mb-1" for="cifNr">{{ __('general.CIF') }}</label>
                            <input type="text" name="cifnr" id="cifNr" class="form-control" aria-label="cifNr" placeholder="" required>
                        </div>

                        <div class="col-sm-6 col-md-6 mb-4">
                            <label class="input-group mb-1" for="phoneNumber">{{ __('general.Phone_Number') }}</label>
                            <input type="text" name="phonenumber" id="phoneNumber" class="form-control" aria-label="phoneNumber" placeholder="" required>
                        </div>

                        <div class="col-sm-12 mb-4">
                            <label class="input-group mb-1" for="countryID">{{ __('general.Country') }}</label>
                            <select class="form-select" name="country_id" id="countryID" aria-label="countryID" required="true">
                                <option value="" disabled selected>{{ __('Select an option...') }}</option>
                                @foreach($countries as $country) <option value="{{ $country->shortname }}">{{ $country->shortname }}</option>@endforeach
                            </select>
                        </div>

                        <div class="col-sm-6 col-md-6 mb-4">
                            <label class="input-group mb-1" for="cityName">{{ __('general.City') }}</label>
                            <input type="text" name="city" id="cityName" class="form-control" aria-label="cityName" placeholder="" required>
                        </div>

                        <div class="col-sm-6 col-md-6 mb-4">
                            <label class="input-group mb-1" for="zipNumber">{{ __('general.ZIP') }}</label>
                            <input type="text" name="zip" id="zipNumber" class="form-control" aria-label="zipNumber" placeholder="" required>
                        </div>

                        <div class="col-sm-6 col-md-6 mb-4">
                            <label class="input-group mb-1" for="emailCompany">{{ __('general.Email') }}</label>
                            <input type="text" name="email" id="emailCompany" class="form-control" aria-label="emailCompany" placeholder="" required>
                        </div>

                        <div class="col-sm-6 col-md-6 mb-4">
                            <label class="input-group mb-1" for="countyName">{{ __('general.County/Area') }}</label>
                            <input type="text" name="county" id="countyName" class="form-control" aria-label="countyName" placeholder="" required>
                        </div>

                        <div class="col-sm-12 mb-4">
                            <label class="input-group mb-1" for="addressName">{{ __('general.Address') }}</label>
                            <input type="text" name="address" id="addressName" class="form-control" aria-label="addressName" placeholder="" required>
                        </div>

                        <div class="col-sm-6 col-md-6 mb-4">
                            <label class="input-group mb-1" for="bankName">{{ __('general.Bank_Name') }}</label>
                            <input type="text" name="bank_name" id="bankName" class="form-control" aria-label="bankName" placeholder="" required>
                        </div>

                        <div class="col-sm-6 col-md-6 mb-4">
                            <label class="input-group mb-1" for="bankAccount">{{ __('general.Bank Account') }}</label>
                            <input type="text" name="bank_account" id="bankAccount" class="form-control" aria-label="bankAccount" placeholder="" required>
                        </div>

                        <div class="col-sm-6 col-md-6 mb-4">
                            <label class="input-group mb-1" for="webSite">{{ __('general.Website') }}</label>
                            <input type="text" name="website" id="webSite" class="form-control" aria-label="webSite" placeholder="" required>
                        </div>

                        <div class="col-sm-6 col-md-6 mb-4">
                            <label class="input-group mb-1" for="defaultCurrency">{{ __('general.Curency') }}</label>
                            <select class="form-select" name="default_currency" id="defaultCurrency" aria-label="defaultCurrency" required="true">
                                <option value="" disabled selected>{{ __('Select an option...') }}</option>
                                @foreach($curencies as $curency) <option value="{{ $curency->id }}">{{ $curency->currencyname }}</option>@endforeach
                            </select>
                        </div>

                        <div class="col-sm-6 col-md-6 mb-4">
                            <label class="input-group mb-1" for="statusCompany">{{ __('general.Status') }}</label>
                            <select class="form-select" name="status" id="statusCompany" aria-label="statusCompany" required="true">
                                <!-- <option value="" disabled selected>{{ __('Select an option...') }}</option> -->
                                <option value="Active">{{ __('general.Active') }}</option>
                                <option value="Inactive">{{ __('general.Inactive') }}</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-sm-12 col-md-12 col-lg-6 col-xlg-6 text-center">{{ __('general.Other') }} {{ __('general.Details') }}<hr>
                <div class="border p-2 align-items-start mb-2">
                    <!-- <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="input-group mb-1" for="companyCAS">{{ __('general.CAS') }}</label>
                            <input type="number" min="0" step="0.01" name="cas" value="{{ old('cas') }}" id="companyCAS" class="form-control" aria-label="companyCAS" required>
                        </div>

                        <div class="col-md-4 mb-3">
                            <label class="input-group mb-1" for="companyCASS">{{ __('general.CASS') }}</label>
                            <input type="number" min="0" step="0.01" name="cass" value="{{ old('cass') }}" id="companyCASS" class="form-control" aria-label="companyCASS" required>
                        </div>

                        <div class="col-md-4 mb-3">
                            <label class="input-group mb-1" for="companyTAX">{{ __('general.TAX') }}</label>
                            <input type="number" min="0" step="0.01" name="tax" value="{{ old('tax') }}" id="companyTAX" class="form-control" aria-label="companyTAX" required>
                        </div>

                        <div class="col-md-4 mb-3">
                            <label class="input-group mb-1" for="companyBaseSalary">{{ __('general.Min_Salary') }}</label>
                            <input type="number" min="0" name="base_salary" value="{{ old('base_salary') }}" id="companyBaseSalary" class="form-control" aria-label="companyBaseSalary" required>
                        </div>

                        <div class="col-md-4 mb-3">
                            <label class="input-group mb-1" for="companyMealTicket">{{ __('general.Meal_Ticket') }} ({{ __('general.Value') }})</label>
                            <input type="number" min="0" name="meal_ticket" value="{{ old('meal_ticket') }}" id="companyMealTicket" class="form-control" aria-label="companyMealTicket" required>
                        </div>

                        <div class="col-md-4 mb-3">
                            <label class="input-group mb-1" for="companyGiftTicket">{{ __('general.Gift_Ticket') }} ({{ __('general.Value') }})</label>
                            <input type="number" min="0" name="gift_ticket" value="{{ old('gift_ticket') }}" id="companyGiftTicket" class="form-control" aria-label="companyGiftTicket" required>
                        </div>

                        <div class="col-md-4 mb-3">
                            <label class="input-group mb-1" for="companyLabourHours">{{ __('general.Labour_Hours') }} ({{ __('general.Per_Week') }})</label>
                            <input type="number" min="0" name="labour_hours" value="{{ old('labour_hours') }}" id="companyLabourHours" class="form-control" aria-label="companyLabourHours" required>
                        </div>  -->                   

                        <div class="col-sm-12 mb-2">
                            <label class="input-group mb-1" for="companyNote">{{ __('general.Note') }}</label>
                            <textarea type="textarea" name="note" id="companyNote" class="form-control" aria-label="companyNote" placeholder="This will be visible in the Invoice footer page." rows="7"></textarea>
                        </div>

                        <div class="col-sm-12 mb-2">
                            <label class="input-group mb-1" for="companyTerm">{{ __('general.Terms') }}</label>
                            <textarea type="textarea" name="term" id="companyTerm" class="form-control" aria-label="companyTerm" placeholder="This will be visible in the Invoice footer page." rows="7"></textarea>
                        </div>
                    </div>
                </div>
            </div>
        </div>

            <input type="submit" class="btn btn-sm btn-success" name="submit" value="{{ __('Submit') }}">
            <!-- <a href="{{ url()->previous() }}" class="btn btn-danger">Cancel</a> -->
            <a href="{{ route('company.index') }}" class="btn btn-sm btn-danger">Cancel</a>
    </div>

</form>

@else
    <div class="shadow p-2 mt-2 bg-body-secondary text-center rounded">
    {{ __('Forbiden access') }}
    </div>
@endif
@stop