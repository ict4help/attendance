@extends('layouts.app')

@section('title', __('TaxType'))

@section('content')

@if(Auth::user()->roleid == 'Admin' OR Auth::user()->roleid == 'HR')

<div class="card shadow">
    <div class="card-header" style="background: #3F4E5E;">
        <div class="d-flex align-items-center gap-2 w-100">
            <a href="{{ route('taxtype.create') }}" class="btn btn-sm btn-outline-warning input-group-text">{{ __('general.Create') }}</a>
            <label class="form-control bg-transparent text-light text-center">{{ __('general.TaxType') }}</label>
            <a href="{{ route('taxtype.create') }}" class="btn btn-sm btn-outline-warning input-group-text">{{ __('general.Create') }}</a>
        </div>
    </div>

    <div class="p-3">
        <table id="example" class="table table-striped table-bordered table-hover table-condensed table-responsive text-start {{ count($taxtypes) > 0 ? 'datatable' : '' }} dt-select" style="width: 100%; font-size: 14px;">
            <thead>
                <tr class="text-bg-secondary">
                    <th>{{ __('general.ID') }}</th>
                    <th>{{ __('general.Name') }}</th>
                    <th>{{ __('general.IsTaxable') }}</th>
                    <th>{{ __('general.CalcType') }}</th>
                    <th>{{ __('general.Status') }}</th>
                    <th>{{ __('general.Created_By') }}</th>
                    <th>{{ __('general.Updated_By') }}</th>
                    <th>{{__('general.Options') }}</th>
                </tr>
            </thead>
            
            <tbody>
                @if (count($taxtypes) > 0)
                    @foreach ($taxtypes as $taxtype)
                    
                        <tr data-entry-id="{{ $taxtype->id }}">
                            <td>{{ $taxtype->id }}</td>
                            <td>{{ $taxtype->name }}</td>
                            @if($taxtype->is_taxable == 'YES')
                            <td>🟢</td>
                            @elseif($taxtype->is_taxable == 'NO')
                            <td>🔴</td>
                            @else
                            <td></td>
                            @endif
                            <td>{{ $taxtype->calc_type }}</td>
                            @if($taxtype->status == 'Active')
                            <td>🟢</td>
                            @elseif($taxtype->status == 'Inactive')
                            <td>🔴</td>
                            @else
                            <td></td>
                            @endif
                            <td>{!! $taxtype->createdUser['name'] ?? ''!!}</td>
                            <td>{!! $taxtype->updatedUser['name'] ?? ''!!}</td>
                            <td>
                                <div class="input-group">
                                    <a href="{{ route('taxtype.show',[$taxtype->id]) }}" class="btn btn-sm btn-outline-secondary" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="{{__('general.View')}}"><i class="bi bi-binoculars"></i></a>
                                    <a href="{{ route('taxtype.edit',[$taxtype->id]) }}" class="btn btn-sm btn-outline-success ms-1" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="{{ __('general.Edit') }}"><i class="bi bi-pencil-square"></i></a>
                                    <form method="POST" action="{{ route('taxtype.destroy',[$taxtype->id]) }}" style="display: inline;" onclick="return confirm('{{__('general.Delete_Confirm')}}');">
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