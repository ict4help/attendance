@extends('layouts.app')

@section('title', __('PayrollSetting'))

@section('content')

@if(Auth::user()->roleid == 'Admin' OR Auth::user()->roleid == 'HR')

<div class="card shadow">
    <div class="card-header" style="background: #3F4E5E;">
        <div class="d-flex align-items-center gap-2 w-100">
            <a href="{{ route('payrollsetting.create') }}" class="btn btn-sm btn-outline-warning input-group-text">{{ __('general.Create') }}</a>
            <label class="form-control bg-transparent text-light text-center">{{ __('general.PayrollSetting') }}</label>
            <a href="{{ route('payrollsetting.create') }}" class="btn btn-sm btn-outline-warning input-group-text">{{ __('general.Create') }}</a>
        </div>
    </div>

    <div class="justify-content-center p-3">
        <table id="examplepayrollsetting" class="table table-striped table-bordered table-hover table-condensed table-responsive text-start {{ count($payrollsettings) > 0 ? 'datatable' : '' }} dt-select" style="width: 100%; font-size: 14px;">
            <thead>
                <tr class="text-bg-secondary">
                    <th>{{ __('ID') }}</th>
                    <th>{{__('general.Date') }}</th>
                    <th>{{ __('general.Status') }}</th>
                    <th>{{ __('general.Cas') }} (%)</th>
                    <th>{{ __('general.Cass') }} (%)</th>
                    <th>{{ __('general.Tax') }} (%)</th>
                    <th>{{ __('general.Min_Salary') }}</th>
                    <th>{{ __('general.Meal_Ticket') }}</th>
                    <th>{{ __('general.Gift_Ticket') }}</th>
                    <th>{{ __('general.Salary') }} {{ __('general.Advance') }} (%)</th>
                    <th>{{ __('general.Under_Years_Old_Short') }} (%)</th>
                    <th>{{ __('general.Under_Years_Tax_Short') }} (%)</th>      
                    <th>{{ __('general.Created_By') }}</th>
                    <th>{{ __('general.Updated_By') }}</th>
                    <th>{{__('general.Options') }}</th>
                </tr>
            </thead>
            
            <tbody>
                @if (count($payrollsettings) > 0)
                    @foreach ($payrollsettings as $payrollsetting)
                    
                        <tr data-entry-id="{{ $payrollsetting->id }}">
                            <td>{{ $payrollsetting->id }}</td>
                            <td>{{ $payrollsetting->setting_date }}</td>
                            @if($payrollsetting->status == 'Active')
                                <td>🟢</td>
                                @elseif($payrollsetting->status == 'Inactive')
                                <td>🔴</td>
                            @else
                                <td></td>
                            @endif
                            <td>{{ $payrollsetting->cas }}</td>
                            <td>{{ $payrollsetting->cass }}</td>
                            <td>{{ $payrollsetting->tax }}</td>
                            <td>{{ $payrollsetting->base_salary }}</td>
                            <td>{{ $payrollsetting->meal_ticket }}</td>
                            <td>{{ $payrollsetting->gift_ticket }}</td>
                            <td>{{ $payrollsetting->salary_advance }}</td>
                            <td>{{ $payrollsetting->is_under_years }}</td> 
                            <td>{{ $payrollsetting->under_years_tax }}</td> 
                            <td>{!! $payrollsetting->createdUser['name'] ?? ''!!}</td>
                            <td>{!! $payrollsetting->updatedUser['name'] ?? ''!!}</td>
                            <td>
                                <div class="input-group">
                                    <a href="{{ route('payrollsetting.show',[$payrollsetting->id]) }}" class="btn btn-sm btn-outline-secondary" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="{{__('general.View')}}"><i class="bi bi-binoculars"></i></a>
                                    <a href="{{ route('payrollsetting.edit',[$payrollsetting->id]) }}" class="btn btn-sm btn-outline-success ms-1" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="{{ __('general.Edit') }}"><i class="bi bi-pencil-square"></i></a>
                                    <form method="POST" action="{{ route('payrollsetting.destroy',[$payrollsetting->id]) }}" style="display: inline;" onclick="return confirm('{{__('general.Delete_Confirm')}}');">
                                    @csrf
                                    @method ('DELETE')
                                        <button class="btn btn-sm btn-outline-danger ms-1" type="submit" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="{{ __('general.Delete') }}"><i class="bi bi-trash3-fill"></i></button>
                                    </form>
                                    <a href="{{ route('payrollsetting.clonePayrollSetting',[$payrollsetting->id]) }}" class="btn btn-sm btn-outline-primary" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="Clone" onclick="return confirm('{{__('general.Clone_Confirm')}}');"><i class="bi bi-copy"></i></a>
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

@section('javascript')

<script type="text/javascript" >

    $('#examplepayrollsetting').DataTable({
    layout: {
      topStart: {
          buttons: ['copy', 'csv', 'excel', 'print']
      }
    },
    scrollX: true,
    responsive: true,
    order: [[0, 'desc']] // Ensure this matches the intended column (0 is the first column, 'desc' for descending)
    //columnDefs: [{ width: '10%', targets: 0 }] //the width of an column (e.g. 0 is first one)

});
</script>

@stop