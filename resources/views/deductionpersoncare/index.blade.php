@extends('layouts.app')

@section('title', __('DeductionPersonCare'))

@section('content')

@if(Auth::user()->roleid == 'Admin' OR Auth::user()->roleid == 'HR')

<div class="card shadow">
    <div class="card-header" style="background: #3F4E5E;">
        <div class="d-flex align-items-center gap-2 w-100">
            <a href="{{ route('deductionpersoncare.create') }}" class="btn btn-sm btn-outline-warning input-group-text">{{ __('general.Create') }}</a>
            <label class="form-control bg-transparent text-light text-center">{{ __('general.DeductionPersonCare') }}</label>
            <a href="{{ route('deductionpersoncare.create') }}" class="btn btn-sm btn-outline-warning input-group-text">{{ __('general.Create') }}</a>
        </div>
    </div>

    <div class="p-3">
        <table id="example" class="table table-striped table-bordered table-hover table-condensed table-responsive text-start {{ count($deductionpersoncares) > 0 ? 'datatable' : '' }} dt-select" style="width: 100%; font-size: 14px;">
            <thead>
                <tr class="text-bg-secondary">
                    <th>{{ __('general.ID') }}</th>
                    <th>{{ __('general.Date') }}</th>                    
                    <th>{{ __('general.Income_Gross_From') }}</th>
                    <th>{{ __('general.Income_Gross_To') }}</th>
                    <th>{{ __('general.No_Person_Care') }}</th>
                    <th>{{ __('general.One_Person_Care') }}</th>
                    <th>{{ __('general.Two_Person_Care') }}</th>
                    <th>{{ __('general.Three_Person_Care') }}</th>
                    <th>{{ __('general.Four_Person_Care') }}</th>
                    <th>{{ __('general.Created_By') }}</th>
                    <th>{{ __('general.Updated_By') }}</th>
                    <th>{{__('general.Options') }}</th>
                </tr>
            </thead>
            
            <tbody>
                @if (count($deductionpersoncares) > 0)
                    @foreach ($deductionpersoncares as $deductionpersoncare)
                    
                        <tr data-entry-id="{{ $deductionpersoncare->id }}">
                            <td>{{ $deductionpersoncare->id }}</td>
                            <td>{{ $deductionpersoncare->deduction_pc_date }}</td>
                            <td>{{ $deductionpersoncare->income_gross_from }}</td>
                            <td>{{ $deductionpersoncare->income_gross_to }}</td>
                            <td>{{ $deductionpersoncare->nopc }}</td>
                            <td>{{ $deductionpersoncare->onepc }}</td>
                            <td>{{ $deductionpersoncare->twopc }}</td>
                            <td>{{ $deductionpersoncare->threepc }}</td>
                            <td>{{ $deductionpersoncare->fourpc }}</td>
                            <td>{!! $deductionpersoncare->createdUser['name'] ?? ''!!}</td>
                            <td>{!! $deductionpersoncare->updatedUser['name'] ?? ''!!}</td>
                            <td>
                                <div class="input-group">
                                    <a href="{{ route('deductionpersoncare.show',[$deductionpersoncare->id]) }}" class="btn btn-sm btn-outline-secondary" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="{{__('general.View')}}"><i class="bi bi-binoculars"></i></a>
                                    <a href="{{ route('deductionpersoncare.edit',[$deductionpersoncare->id]) }}" class="btn btn-sm btn-outline-success ms-1" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="{{ __('general.Edit') }}"><i class="bi bi-pencil-square"></i></a>
                                    <form method="POST" action="{{ route('deductionpersoncare.destroy',[$deductionpersoncare->id]) }}" style="display: inline;" onclick="return confirm('{{__('general.Delete_Confirm')}}');">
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