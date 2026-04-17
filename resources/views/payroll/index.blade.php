@extends('layouts.app')

@php
    use Carbon\Carbon;

    $daysInMonth = Carbon::create($year, $month, 1)->daysInMonth;
@endphp

@section('content')

@section('title', __('general.Payroll'))

@if(Auth::user()->roleid == 'Admin' OR Auth::user()->roleid == 'HR')

<div class="card shadow">
    <div class="card-body p-3">
        <table id="example" class="table table-sm table-striped table-bordered table-hover table-condensed table-responsive text-start {{ count($users) > 0 ? 'datatable' : '' }} dt-select" style="width: 100%; font-size: 14px;">
            <thead>
                <tr>
                    <th>{{ __('ID') }}</th>
                    <th>{{ __('general.Employee') }}</th>                    
                    <th>{{ __('general.Worked_Days') }}</th>
                    <th>{{ __('general.Paid_Leave') }}</th>
                    <th>{{ __('general.Unpaid_Leave') }}</th>
                    <th>{{ __('general.Brut') }}</th>
                    <th>{{ __('general.Total_Tax') }}</th>
                    <th>{{ __('general.Net') }}</th>
                    <th>{{ __('general.Options') }}</th>
                </tr>
            </thead>

            <tbody>
                @if (count($payrolls) > 0)
                    @foreach ($users as $user)
                        @php
                            $payroll = $payrolls[$user->id] ?? null;
                        @endphp

                        <tr data-entry-id="{{ $payroll->id }}">
                            <td>{{ $user->id }}</td>
                            <td>{{ $user->name }}</td>
                            <td>{{ $payroll->workedhours / 8 ?? 0 }}</td>
                            <td>{{ $payroll->paidleavedays ?? 0 }}</td>
                            <td>{{ $payroll->unpaidleavedays ?? 0 }}</td>
                            <td><b>{{ $payroll->brut ?? 0 }}</b></td>
                            <td><b>{{ $payroll->tax ?? 0 }}</b></td>
                            <td><b>{{ $payroll->net ?? 0 }}</b></td>
                            <td>
                                <a href="{{ route('payroll.payslip', $payroll->id) }}" class="btn btn-sm btn-success" target="_blank"><i class="bi bi-file-earmark-pdf"></i> {{ __('general.Payslip') }}</a>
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
    <div class="badge bg-dark col-md-12" style="height: 2rem;">
        <h6>{{ __('general.Forbiden_Page_Access_User') }}</h6>
    </div>
@endif
@stop