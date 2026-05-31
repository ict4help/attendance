@extends('layouts.app')

@section('title', __('Company | Show'))

@section('content')

@if(Auth::user()->roleid == 'Admin' OR Auth::user()->roleid == 'HR')

    <div class="text-center text-light fs-4 mb-4">
        {{ __('general.Company') }} | {{ __('general.View') }}
    </div><hr>

    <div class="shadow p-2 mt-2 bg-body-tertiary rounded">
            
        <div class="row">
            <div class="col-sm-12 col-md-12 col-lg-6 col-xlg-6 text-center mb-2">{{ __('general.Company') }} {{ __('general.Details') }}<hr>
                <div class="border p-2 align-items-start">
                    <div class="row">
                        <div class="col-sm-12 mb-4">
                            <label class="input-group mb-1" for="companyName">{{ __('general.Name') }}</label>
                            <input type="text" name="name" value="{{ $company->name }}" id="companieName" class="form-control" aria-label="companieName" placeholder="" disabled>
                        </div>

                        <div class="col-sm-6 col-md-6 mb-4">
                            <label class="input-group mb-1" for="vatNr">{{ __('general.VAT') }}</label>
                            <input type="text" name="vatnr" value="{{ $company->vatnr }}" id="vatNr" class="form-control" aria-label="vatNr" placeholder="" disabled>
                        </div>

                        <div class="col-sm-6 col-md-6 mb-4">
                            <label class="input-group mb-1" for="cuiNr">{{ __('general.CUI') }}</label>
                            <input type="text" name="cuinr" value="{{ $company->cuinr }}" id="cuiNr" class="form-control" aria-label="cuiNr" placeholder="" disabled>
                        </div>

                        <div class="col-sm-6 col-md-6 mb-4">
                            <label class="input-group mb-1" for="cifNr">{{ __('general.CIF') }}</label>
                            <input type="text" name="cifnr" value="{{ $company->cifnr }}" id="cifNr" class="form-control" aria-label="cifNr" placeholder="" disabled>
                        </div>

                        <div class="col-sm-6 col-md-6 mb-4">
                            <label class="input-group mb-1" for="phoneNumber">{{ __('general.Phone_Number') }}</label>
                            <input type="text" name="phonenumber" value="{{ $company->phonenumber }}" id="phoneNumber" class="form-control" aria-label="phoneNumber" placeholder="" disabled>
                        </div>

                        <div class="col-sm-12 mb-4">
                            <label class="input-group mb-1" for="countryID">{{ __('general.Country') }}</label>
                            <select class="form-select" name="country_id" id="countryID" aria-label="countryID" disabled="true">
                                <option value="{{ $company->country_id }}" selected>{{ $company->country_id }}</option>
                                @foreach($countries as $country) <option value="{{ $country->shortname }}">{{ $country->shortname }}</option>@endforeach
                            </select>
                        </div>

                        <div class="col-sm-6 col-md-6 mb-4">
                            <label class="input-group mb-1" for="cityName">{{ __('general.City') }}</label>
                            <input type="text" name="city" value="{{ $company->city }}" id="cityName" class="form-control" aria-label="cityName" placeholder="" disabled>
                        </div>

                        <div class="col-sm-6 col-md-6 mb-4">
                            <label class="input-group mb-1" for="zipNumber">{{ __('ZIP') }}</label>
                            <input type="text" name="zip" value="{{ $company->zip }}" id="zipNumber" class="form-control" aria-label="zipNumber" placeholder="" disabled>
                        </div>

                        <div class="col-sm-6 col-md-6 mb-4">
                            <label class="input-group mb-1" for="emailCompany">{{ __('general.Email') }}</label>
                            <input type="text" name="email" value="{{ $company->email }}" id="emailCompany" class="form-control" aria-label="emailCompany" placeholder="" disabled>
                        </div>

                        <div class="col-sm-6 col-md-6 mb-4">
                            <label class="input-group mb-1" for="countyName">{{ __('general.County/Area') }}</label>
                            <input type="text" name="county" value="{{ $company->county }}" id="countyName" class="form-control" aria-label="countyName" placeholder="" disabled>
                        </div>

                        <div class="col-sm-12 mb-4">
                            <label class="input-group mb-1" for="addressName">{{ __('general.Address') }}</label>
                            <input type="text" name="address" value="{{ $company->address }}" id="addressName" class="form-control" aria-label="addressName" placeholder="" disabled>
                        </div>

                        <div class="col-sm-6 col-md-6 mb-4">
                            <label class="input-group mb-1" for="bankName">{{ __('general.Bank_Name') }}</label>
                            <input type="text" name="bank_name" value="{{ $company->bank_name }}" id="bankName" class="form-control" aria-label="bankName" placeholder="" disabled>
                        </div>

                        <div class="col-sm-6 col-md-6 mb-4">
                            <label class="input-group mb-1" for="bankAccount">{{ __('general.Bank_Account') }}</label>
                            <input type="text" name="bank_account" value="{{ $company->bank_account }}" id="bankAccount" class="form-control" aria-label="bankAccount" placeholder="" disabled>
                        </div>

                        <div class="col-sm-6 col-md-6 mb-4">
                            <label class="input-group mb-1" for="webSite">{{ __('general.Website') }}</label>
                            <input type="text" name="website" value="{{ $company->website }}" id="webSite" class="form-control" aria-label="webSite" placeholder="" disabled>
                        </div>

                        <div class="col-sm-6 col-md-6 mb-4">
                            <label class="input-group mb-1" for="defaultCurrency">{{ __('Curency') }}</label>
                            <select class="form-select" name="default_currency" id="defaultCurrency" aria-label="defaultCurrency" disabled>
                                @foreach($curencies as $curency)
                                    <option value="{{ $curency->id }}"
                                        @if($curency->id == $company->default_currency) selected @endif>
                                        {{ $curency->currencyname }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-sm-6 col-md-6 mb-4">
                            <label class="input-group mb-1" for="statusCompany">{{ __('general.Status') }}</label>
                            <select class="form-select" name="status" id="statusCompany" aria-label="statusCompany" disabled>
                                @php
                                    $status1 = ['Active', 'Inactive'];
                                @endphp
                                @foreach ($status1 as $status)
                                    <option value="{{ $status }}" {{ $company->status === $status ? 'selected' : '' }}>
                                        {{ __('general.' . $status) }}
                                    </option>
                                @endforeach            
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-sm-12 col-md-12 col-lg-6 col-xlg-6 text-center">{{ __('general.Other') }} {{ __('general.Details') }}<hr>
                <div class="border p-2 align-items-start mb-2">
                    <div class="row">
                        <!-- <div class="col-md-4 mb-3">
                            <label class="input-group mb-1" for="companyCAS">{{ __('general.CAS') }}</label>
                            <input type="number" min="0" step="0.01" name="cas" value="{{ $company->cas }}" id="companyCAS" class="form-control" aria-label="companyCAS" disabled>
                        </div>

                        <div class="col-md-4 mb-3">
                            <label class="input-group mb-1" for="companyCASS">{{ __('general.CASS') }}</label>
                            <input type="number" min="0" step="0.01" name="cass" value="{{ $company->cass }}" id="companyCASS" class="form-control" aria-label="companyCASS" disabled>
                        </div>

                        <div class="col-md-4 mb-3">
                            <label class="input-group mb-1" for="companyTAX">{{ __('general.TAX') }}</label>
                            <input type="number" min="0" step="0.01" name="tax" value="{{ $company->tax }}" id="companyTAX" class="form-control" aria-label="companyTAX" disabled>
                        </div>

                        <div class="col-md-4 mb-3">
                            <label class="input-group mb-1" for="companyBaseSalary">{{ __('general.Min_Salary') }}</label>
                            <input type="number" min="0" name="base_salary" value="{{ $company->base_salary }}" id="companyBaseSalary" class="form-control" aria-label="companyBaseSalary" disabled>
                        </div>

                        <div class="col-md-4 mb-3">
                            <label class="input-group mb-1" for="companyMealTicket">{{ __('general.Meal_Ticket') }} ({{ __('general.Value') }})</label>
                            <input type="number" min="0" step="1" name="meal_ticket" value="{{ $company->meal_ticket }}" id="companyMealTicket" class="form-control" aria-label="companyMealTicket" disabled>
                        </div>

                        <div class="col-md-4 mb-3">
                            <label class="input-group mb-1" for="companyGiftTicket">{{ __('general.Gift_Ticket') }} ({{ __('general.Value') }})</label>
                            <input type="number" min="0" name="gift_ticket" value="{{ $company->gift_ticket }}" id="companyGiftTicket" class="form-control" aria-label="companyGiftTicket" disabled>
                        </div>

                        <div class="col-md-4 mb-3">
                            <label class="input-group mb-1" for="companyLabourHours">{{ __('general.Labour_Hours') }} ({{ __('general.Per_Week') }})</label>
                            <input type="number" min="0" name="labour_hours" value="{{ $company->labour_hours }}" id="companyLabourHours" class="form-control" aria-label="companyLabourHours" disabled>
                        </div> -->                    

                        <div class="col-sm-12 mb-2">
                            <label class="input-group mb-1" for="companyNote">{{ __('general.Notes') }}</label>
                            <textarea type="textarea" name="note" id="companyNote" class="form-control" aria-label="companyNote" placeholder="This will be visible in the Invoice footer page." rows="7" disabled>{{ $company->note }}</textarea>
                        </div>

                        <div class="col-sm-12 mb-2">
                            <label class="input-group mb-1" for="companyTerm">{{ __('general.Terms') }}</label>
                            <textarea type="textarea" name="term" id="companyTerm" class="form-control" aria-label="companyTerm" placeholder="This will be visible in the Invoice footer page." rows="7" disabled>{{ $company->term }}</textarea>
                        </div>
                    </div>
                </div>
            </div>

        </div><!-- <hr> -->

                <input type="submit" class="btn btn-sm btn-success" name="submit" value="{{ __('Submit') }}">
                <!-- <a href="{{ url()->previous() }}" class="btn btn-danger">Cancel</a> -->
                <a href="{{ route('company.index') }}" class="btn btn-sm btn-danger">Cancel</a>
    </div>

@else
    <div class="shadow p-2 mt-2 bg-body-secondary text-center rounded">
    {{ __('Forbiden access') }}
    </div>
@endif
@stop