<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Payslip</title>

    <style>
        body {
            font-family: DejaVu Sans;
            font-size: 12px;
            color: #333;
        }

        .container { padding: 20px; }

        .header {
            text-align: center;
            margin-bottom: 20px;
        }

        .title {
            font-size: 18px;
            font-weight: bold;
        }

        .section { margin-bottom: 15px; }

        .box {
            border: 1px solid #ccc;
            padding: 10px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 10px;
        }

        th, td {
            border: 1px solid #ccc;
            padding: 6px;
        }

        th {
            background: #f2f2f2;
            text-align: left;
        }

        .right { text-align: right; }

        .total {
            font-size: 12px;
            font-weight: bold;
        }

        .section-title {
            margin: 10px 0 5px;
            font-weight: bold;
        }
    </style>
</head>

<body>
<div class="container">

    {{-- HEADER --}}
    <div class="header">
        <div class="title">PAYSLIP</div>
        <div>{{ $payroll->month }}/{{ $payroll->year }}</div>
    </div>

    {{-- COMPANY + EMPLOYEE --}}
    <div class="section">
        <table>
            <tr>
                <td class="box">
                    <strong>{{ __('general.Company') }}</strong><br>
                    {{ config('app.name') }}<br>
                    {{ __('general.CUI') }}: RO123456<br>
                    {{ __('general.Bank_Account') }}: RO00BANK0000000000
                </td>
                <td class="box">
                    <strong>{{ __('general.Employee') }}</strong><br>
                    {{ $user->name }}<br>
                    ID: {{ $user->id }}<br>
                    Email: {{ $user->email }}
                </td>
            </tr>
        </table>
    </div>

    {{-- WORK SUMMARY --}}
    <div class="section">
        <div class="section-title">Work Summary</div>
        <table>
            <tr>
                <th>{{ __('general.Worked_Days') }}</th>
                <th>{{ __('general.Worked_Hours') }}</th>
                <th>{{ __('general.Paid_Leave') }}</th>
                <th>{{ __('general.Unpaid_Leave') }}</th>
            </tr>
            <tr>
                <td>{{ $payroll->workeddays ?? 0 }}</td>
                <td>{{ $payroll->workedhours ?? 0 }}</td>
                <td>{{ $payroll->paidleavedays ?? 0 }}</td>
                <td>{{ $payroll->unpaidleavedays ?? 0 }}</td>
            </tr>
        </table>
    </div>

    {{-- EARNINGS --}}
    <div class="section">
        <div class="section-title">{{ __('general.Salary') }}</div>
        <table>
            <tr>
                <th>{{ __('general.Description') }}</th>
                <th class="right">{{ __('general.Amount') }}</th>
            </tr>

            <tr>
                <td>{{ __('general.Base_Salary') }}</td>
                <td class="right">@money($user->salary)</td>
            </tr>

            @if(isset($payroll->earnings))
                @foreach($payroll->earnings as $e)
                    <tr>
                        <td>{{ $e->type->name ?? 'Earning' }}</td>
                        <td class="right">@money($e->amount)</td>
                    </tr>
                @endforeach
            @endif

        </table>
    </div>

    {{-- OVERTIME --}}
    <div class="section">
        <div class="section-title">{{ __('general.Overtime') }}</div>

        <table>
            <tr>
                <th>{{ __('general.Description') }}</th>
                <th class="right">{{ __('general.Hours') }}</th>
                <th class="right">{{ __('general.Amount') }}</th>
            </tr>
            <tr>
                <td class="total">{{ __('general.Total_Overtime_Pay') }}</td>
                <td class="right">@money($payroll->overtimehours)</td>
                <td class="right total">@money($payroll->overtimepay)</td>
            </tr>
        </table>
    </div>

    {{-- BENEFITS --}}
    <div class="section">
        <div class="section-title">{{ __('general.Benefits') }}</div>
        <table>
            <tr>
                <th>{{ __('general.Description') }}</th>
                <th class="right">{{ __('general.Amount') }}</th>
            </tr>
            <tr>
                <td class="total">{{ __('general.Bonus_Fidelity') }}</td>
                <td class="right total">@money($payroll->bonusfidelity)</td>
            </tr>
            <tr>
                <td class="total">{{ __('general.Bonus_Transport') }}</td>
                <td class="right total">@money($payroll->bonustransport)</td>
            </tr>
        </table>
    </div>

    {{-- VACATION --}}
    <div class="section">
        <div class="section-title">{{ __('general.Vacation') }}</div>

        <table>
            <tr>
                <th>{{ __('general.Description') }}</th>
                <th class="right">{{ __('general.Days') }}</th>
                <th class="right">{{ __('general.Amount') }}</th>
            </tr>
            <tr>
                <td class="total">{{ __('general.Vacation') }}</td>
                <td class="right">@money($payroll->vacationdays)</td>
                <td class="right total">@money($payroll->vacationpay)</td>
            </tr>
        </table>
    </div>

    {{-- DEDUCTIONS --}}
    <div class="section">
        <div class="section-title">{{ __('general.Deductions') }}</div>
        <table>
            <tr>
                <th>{{ __('general.Description') }}</th>
                <th class="right">{{ __('general.Amount') }}</th>
            </tr>
            <tr>
                <td class="total">{{ __('general.Under_Years_Old_Short') }}</td>
                <td class="right total">@money($payroll->underxyear)</td>
            </tr>
            <tr>
                <td class="total">{{ __('general.Person_Care') }}</td>
                <td class="right total">@money($payroll->personcare)</td>
            </tr>
            <tr>
                <td class="total">{{ __('general.Child_Study') }}</td>
                <td class="right total">@money($payroll->childstudy)</td>
            </tr>
        </table>
    </div>

    {{-- TAXES --}}
    <div class="section">
        <div class="section-title">{{ __('general.Taxes') }}</div>

        <table>
            <tr>
                <th>{{ __('general.Description') }}</th>
                <th class="right">Amount</th>
            </tr>
            <tr>
                <td>{{ __('general.CAS') }}</td>
                <td class="right">@money($payroll->cas)</td>
            </tr>
            <tr>
                <td>{{ __('general.CASS') }}</td>
                <td class="right">@money($payroll->cass)</td>
            </tr>
            <tr>
                <td>{{ __('general.Income_Tax') }}</td>
                <td class="right">@money($payroll->tax)</td>
            </tr>
        </table>
    </div>

    {{-- NET --}}
    <div class="section">
        <div class="section-title">{{ __('general.Salary') }}</div>

        <table>
            <tr>
                <td>{{ __('general.Net_Salary') }}</td>
                <td class="right">@money($payroll->netsalary)</td>
            </tr>
            <tr>
                <td>{{ __('general.Meal_Ticket') }}</td>
                <td class="right">@money($payroll->mealticket)</td>
            </tr>
            <tr>
                <td>{{ __('general.Gift_Ticket') }}</td>
                <td class="right">@money($payroll->giftticket)</td>
            </tr>
            <tr>
                <td>{{ __('general.Advance') }}</td>
                <td class="right">@money($payroll->advancesalary)</td>
            </tr>
            <tr>
                <td class="total">{{ __('general.Remain_Salary') }}</td>
                <td class="right total">@money($payroll->remainsalary)</td>
            </tr>
        </table>
    </div>

    {{-- FOOTER --}}
    <div class="section" style="margin-top: 30px;">
        <table>
            <tr>
                <td style="text-align:center;">
                    ___________________<br>
                    {{ __('general.Employer_Signature') }}
                </td>
                <td style="text-align:center;">
                    ___________________<br>
                    {{ __('general.Employee_Signature') }}
                </td>
            </tr>
        </table>
    </div>

</div>
</body>
</html>