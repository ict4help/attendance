@extends('layouts.app')

@section('title', __('Currency'))

@section('content')

@if(Auth::user()->roleid == 'Admin' OR Auth::user()->roleid == 'HR')

<div class="card shadow">
    <div class="card-header" style="background: #3F4E5E;">
        <div class="d-flex align-items-center gap-2 w-100">
            <a href="{{ route('currency.create') }}" class="btn btn-sm btn-outline-warning input-group-text">{{ __('general.Create') }}</a>
            <label class="form-control bg-transparent text-light text-center">{{ __('general.Currency') }}</label>
            <a href="{{ route('currency.create') }}" class="btn btn-sm btn-outline-warning input-group-text">{{ __('general.Create') }}</a>
        </div>
    </div>

    <div class="p-3">
        <table id="example" class="table table-striped table-bordered table-hover table-condensed table-responsive text-start {{ count($currencies) > 0 ? 'datatable' : '' }} dt-select" style="width: 100%; font-size: 14px;">
            <thead>
                <tr class="text-bg-secondary">
                    <th>{{ __('Symbol') }}</th>
                    <th>{{ __('Name') }}</th>
                    <th>{{ __('Status') }}</th>
                    <th>{{ __('Created By') }}</th>
                    <th>{{ __('Updated By') }}</th>
                    <th>{{__('Options') }}</th>
                </tr>
            </thead>
            
            <tbody>
                @if (count($currencies) > 0)
                    @foreach ($currencies as $currency)
                    
                        <tr data-entry-id="{{ $currency->id }}">
                            <td>{{ $currency->currencysymbol }}</td>
                            <td>{{ $currency->currencyname }}</td>
                            <td>{!! __('general.' . $currency->status) !!}</td>
                            <td>{!! $currency->currencyUserName['name'] ?? ''!!}</td>
                            <td>{!! $currency->currencyUpdatedUserName['name'] ?? ''!!}</td>
                            <td>
                                <div class="input-group">
                                    <!-- <a href="{{ route('currency.show',[$currency->id]) }}" class="btn btn-sm btn-outline-secondary" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="{{__('general.View')}}"><i class="bi bi-binoculars"></i></a> -->
                                    <a href="{{ route('currency.edit',[$currency->id]) }}" class="btn btn-sm btn-outline-success ms-1" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="{{ __('general.Edit') }}"><i class="bi bi-pencil-square"></i></a>
                                    <form method="POST" action="{{ route('currency.destroy',[$currency->id]) }}" style="display: inline;" onclick="return confirm('{{__('general.Delete_Confirm')}}');">
                                    @csrf
                                    @method ('DELETE')
                                        <button class="btn btn-sm btn-outline-danger ms-1" type="submit" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="{{ __('general.Delete') }}"><i class="bi bi-trash3-fill"></i></button>
                                    </form>
                                </div>
                            </td>
                        </tr>                                            
                    @endforeach
                @else
                @endif
            </tbody>
        </table>
    </div>
</div>
@else
    <div class="shadow p-2 mt-2 bg-body-secondary text-center rounded">
    {{ __('Forbiden access') }}
    </div>
@endif
@stop