@extends('layouts.app')

@section('title', __('Country'))

@section('content')

@if(Auth::user()->roleid == 'Admin' OR Auth::user()->roleid == 'HR')

<div class="card shadow">
    <div class="card-header" style="background: #3F4E5E;">
        <div class="d-flex align-items-center gap-2 w-100">
            <a href="{{ route('country.create') }}" class="btn btn-sm btn-outline-warning input-group-text">{{ __('general.Create') }}</a>
            <label class="form-control bg-transparent text-light text-center">{{ __('general.Country') }}</label>
            <a href="{{ route('country.create') }}" class="btn btn-sm btn-outline-warning input-group-text">{{ __('general.Create') }}</a>
        </div>
    </div>

    <div class="p-3">
        <table id="example" class="table table-striped table-bordered table-hover table-condensed table-responsive text-start {{ count($countries) > 0 ? 'datatable' : '' }} dt-select" style="width: 100%; font-size: 14px;">
            <thead>
                <tr class="text-bg-secondary">
                    <th>{{ __('ID') }}</th>
                    <th>{{ __('general.Code_Short') }}</th>
                    <th>{{ __('general.Code_Long') }}</th>
                    <th>{{ __('general.Short_Name') }}</th>
                    <th>{{ __('general.Long_Name') }}</th>
                    <th>{{ __('general.Code_CAEN') }}</th>
                    <th>{{ __('general.Phone_Prefix') }}</th>
                    <th>{{ __('general.URL_Suffix') }}</th>
                    <th>{{ __('general.Status') }}</th>
                    <th>{{ __('general.Created_By') }}</th>
                    <th>{{ __('general.Updated_By') }}</th>
                    <th>{{__('Options') }}</th>
                </tr>
            </thead>
            
            <tbody>
                @if (count($countries) > 0)
                    @foreach ($countries as $country)
                    
                        <tr data-entry-id="{{ $country->id }}">
                            <td>{{ $country->id }}</td>
                            <td>{{ $country->countrycodeshort }}</td>
                            <td>{{ $country->countrycodelong }}</td>
                            <td>{{ $country->shortname }}</td>
                            <td>{{ $country->longname }}</td>
                            <td>{{ $country->codecaen }}</td>
                            <td>{{ $country->phonecode }}</td>
                            <td>{{ $country->urlsuffix }}</td>
                            <td>{!! __('general.' . $country->status) !!}</td>
                            <td>{!! $country->countryUserName['name'] ?? ''!!}</td>
                            <td>{!! $country->countryUpdatedUserName['name'] ?? ''!!}</td>
                            <td>
                                <div class="input-group">
                                    <a href="{{ route('country.show',[$country->id]) }}" class="btn btn-sm btn-outline-secondary" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="{{__('general.View')}}"><i class="bi bi-binoculars"></i></a>
                                    <a href="{{ route('country.edit',[$country->id]) }}" class="btn btn-sm btn-outline-success ms-1" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="{{ __('general.Edit') }}"><i class="bi bi-pencil-square"></i></a>
                                    <form method="POST" action="{{ route('country.destroy',[$country->id]) }}" style="display: inline;" onclick="return confirm('{{__('general.Delete_Confirm')}}');">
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