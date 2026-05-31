@extends('layouts.app')

@section('title', __('Deduction'))

@section('content')

@if(Auth::user()->roleid == 'Admin' OR Auth::user()->roleid == 'HR')

<div class="card shadow">
    <div class="card-header" style="background: #3F4E5E;">
        <div class="d-flex align-items-center gap-2 w-100">
            <a href="{{ route('deduction.create') }}" class="btn btn-sm btn-outline-warning input-group-text">{{ __('general.Create') }}</a>
            <label class="form-control bg-transparent text-light text-center">{{ __('general.Deductions') }}</label>
            <a href="{{ route('deduction.create') }}" class="btn btn-sm btn-outline-warning input-group-text">{{ __('general.Create') }}</a>
        </div>
    </div>

    <div class="p-3">
        <table id="example" class="table table-striped table-bordered table-hover table-condensed table-responsive text-start {{ count($deductions) > 0 ? 'datatable' : '' }} dt-select" style="width: 100%; font-size: 14px;">
            <thead>
                <tr class="text-bg-secondary">
                    <th>{{ __('general.ID') }}</th>
                    <th>{{ __('general.Date') }}</th>                    
                    <th>{{ __('general.Name') }}</th>
                    <th>{{ __('general.Code') }}</th>
                    <th>{{ __('general.IsCAS') }}</th>
                    <th>{{ __('general.IsCASS') }}</th>
                    <th>{{ __('general.IsTaxable') }}</th>
                    <th>{{ __('general.Amount') }}</th>
                    <th>{{ __('general.CalcType') }}</th>
                    <th>{{ __('general.Status') }}</th>
                    <th>{{ __('general.Created_By') }}</th>
                    <th>{{ __('general.Updated_By') }}</th>
                    <th>{{__('general.Options') }}</th>
                </tr>
            </thead>
            
            <tbody>
                @if (count($deductions) > 0)
                    @foreach ($deductions as $deduction)
                    
                        <tr data-entry-id="{{ $deduction->id }}">
                            <td>{{ $deduction->id }}</td>
                            <td>{{ $deduction->deduction_date }}</td>
                            <td>{{ $deduction->name }}</td>
                            <td>{{ $deduction->deduction_code }}</td>
                            @if($deduction->is_cas == 'YES')
                            <td>🟢</td>
                            @elseif($deduction->is_cas == 'NO')
                            <td>🔴</td>
                            @else
                            <td></td>
                            @endif
                            @if($deduction->is_cass == 'YES')
                            <td>🟢</td>
                            @elseif($deduction->is_cass == 'NO')
                            <td>🔴</td>
                            @else
                            <td></td>
                            @endif
                            @if($deduction->is_taxable == 'YES')
                            <td>🟢</td>
                            @elseif($deduction->is_taxable == 'NO')
                            <td>🔴</td>
                            @else
                            <td></td>
                            @endif
                            <td>{{ $deduction->amount }}</td>
                            <td>{{ $deduction->calc_type }}</td>                            
                            @if($deduction->status == 'Active')
                            <td>🟢</td>
                            @elseif($deduction->status == 'Inactive')
                            <td>🔴</td>
                            @else
                            <td></td>
                            @endif
                            <td>{!! $deduction->createdUser['name'] ?? ''!!}</td>
                            <td>{!! $deduction->updatedUser['name'] ?? ''!!}</td>
                            <td>
                                <div class="input-group">
                                    <a href="{{ route('deduction.show',[$deduction->id]) }}" class="btn btn-sm btn-outline-secondary" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="{{__('general.View')}}"><i class="bi bi-binoculars"></i></a>
                                    <a href="{{ route('deduction.edit',[$deduction->id]) }}" class="btn btn-sm btn-outline-success ms-1" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="{{ __('general.Edit') }}"><i class="bi bi-pencil-square"></i></a>
                                    <form method="POST" action="{{ route('deduction.destroy',[$deduction->id]) }}" style="display: inline;" onclick="return confirm('{{__('general.Delete_Confirm')}}');">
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