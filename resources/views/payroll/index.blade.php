@extends('layouts.app')

@section('title', __('general.Payroll'))

@section('content')

@if(Auth::user()->roleid == 'Admin' OR Auth::user()->roleid == 'HR')

<div class="card shadow">
    <div class="card-body p-3">
        <table id="example" class="table table-sm table-striped table-bordered table-hover table-condensed table-responsive text-start {{ count($payrolls) > 0 ? 'datatable' : '' }} dt-select" style="width: 100%; font-size: 14px;">
            <thead>
                <tr>
                    <th>{{ __('ID') }}</th>
                    <th>{{ __('general.Employee') }}</th>                    
                    <th>{{ __('general.Worked_Days') }}</th>
                    <th>{{ __('general.Base_Salary') }}</th>
                    <th>{{ __('general.Worked_Hours') }}</th>
                    <th>{{ __('general.Sal_Worked_Hours') }}</th>                   
                    <th>{{ __('general.Sal_Worked_Hours_Awarded') }}</th> 
                    <th>{{ __('general.Paid_Leave') }}</th>
                    <th>{{ __('general.Unpaid_Leave') }}</th>
                    <th>{{ __('general.Overtime_Hours') }}</th>
                    <th>{{ __('general.Overtime_Pay') }}</th>
                    <th>{{ __('general.Benefits') }}</th>
                    <th>{{ __('general.Vacation_Days') }}</th>
                    <th>{{ __('general.Vacation_Pay') }}</th>
                    <th>{{ __('general.Total_Gross') }}</th>
                    <th>{{ __('general.Meal_Ticket') }}</th>
                    <th>{{ __('general.Gift_Ticket') }}</th>
                    <th>{{ __('general.Cas') }}</th>
                    <th>{{ __('general.Cass') }}</th>
                    <th>{{ __('general.Net_Income') }}</th>
                    <th>{{ __('general.Deductions') }} {{ __('general.Under_Years_Old_Short') }}</th>
                    <th>{{ __('general.Deductions') }} {{ __('general.Person_Care') }}</th>
                    <th>{{ __('general.Deductions') }} {{ __('general.Child_Study') }}</th>
                    <th>{{ __('general.Taxable_Income') }}</th>
                    <th>{{ __('general.Taxes') }}</th>
                    <th>{{ __('general.Net_Salary') }}</th>
                    <th>{{ __('general.Advance') }}</th>
                    <th>{{ __('general.Remain_Salary') }}</th>
                    <th>{{ __('general.Options') }}</th>
                </tr>
            </thead>

            <tbody>
                @if (count($payrolls) > 0)
                    @foreach ($payrolls as $payroll)
                        <tr data-entry-id="{{ $payroll->id }}">
                            <td>{{ $payroll->id }}</td>
                            <td>{{ $payroll->user->name }}</td>
                            <td>{{ $payroll->workeddays ?? 0 }}</td>
                            <td>{{ $payroll->basesalary ?? 0 }}</td>
                            <td>{{ $payroll->workedhours ?? 0 }}</td>
                            <!-- <td><b>{{ $payroll->salworkedhours ?? 0 }}</b></td> -->
                            <td><b>@money($payroll->salworkedhours)</b></td>
                            <!-- <td><b>{{ $payroll->salworkedhoursawarded ?? 0 }}</b></td> -->
                            <td><b>@money($payroll->salworkedhoursawarded)</b></td>
                            <td>{{ $payroll->paidleavedays ?? 0 }}</td>
                            <td>{{ $payroll->unpaidleavedays ?? 0 }}</td>
                            <td><b>{{ $payroll->overtimehours ?? 0 }}</b></td>
                            <!-- <td><b>{{ $payroll->overtimepay ?? 0 }}</b></td> -->
                            <td><b>@money($payroll->overtimepay)</b></td>
                            <td><b>{{ $payroll->benefittotal ?? 0 }}</b></td>
                            <td><b>{{ $payroll->vacationdays ?? 0 }}</b></td>
                            <!-- <td><b>{{ $payroll->vacationpay ?? 0 }}</b></td> -->
                            <td><b>@money($payroll->vacationpay)</b></td>
                            <td><b>{{ $payroll->totalgross ?? 0 }}</b></td>
                            <td><b>{{ $payroll->mealticket ?? 0 }}</b></td>
                            <td><b>{{ $payroll->giftticket ?? 0 }}</b></td>
                            <!-- <td><b>{{ $payroll->cas ?? 0 }}</b></td> -->
                            <td><b>@money($payroll->cas)</b></td>
                            <!-- <td><b>{{ $payroll->cass ?? 0 }}</b></td> -->
                            <td><b>@money($payroll->cass)</b></td>
                            <!-- <td><b>{{ $payroll->netincome ?? 0 }}</b></td> -->
                            <td><b>@money($payroll->netincome)</b></td>
                            <!-- <td><b>{{ $payroll->underxyear ?? 0 }}</b></td> -->
                            <td><b>@money($payroll->underxyear)</b></td>
                            <!-- <td><b>{{ $payroll->personcare ?? 0 }}</b></td> -->
                            <td><b>@money($payroll->personcare)</b></td>
                            <!-- <td><b>{{ $payroll->childstudy ?? 0 }}</b></td> -->
                            <td><b>@money($payroll->childstudy)</b></td>
                            <!-- <td><b>{{ $payroll->taxableincome ?? 0 }}</b></td> -->
                            <td><b>@money($payroll->taxableincome)</b></td>
                            <!-- <td><b>{{ $payroll->tax ?? 0 }}</b></td> -->
                            <td><b>@money($payroll->tax)</b></td>
                            <!-- <td><b>{{ $payroll->netsalary ?? 0 }}</b></td> -->
                            <td><b>@money($payroll->netsalary)</b></td>
                            <!-- <td><b>{{ $payroll->advancesalary ?? 0 }}</b></td> -->
                            <td><b>@money($payroll->advancesalary)</b></td>
                            <!-- <td><b>{{ $payroll->remainsalary ?? 0 }}</b></td> -->
                            <td><b>@money($payroll->remainsalary)</b></td>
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