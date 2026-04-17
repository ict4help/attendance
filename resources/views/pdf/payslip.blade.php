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
            font-size: 14px;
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
                    <strong>Company</strong><br>
                    {{ config('app.name') }}<br>
                    CUI: RO123456<br>
                    IBAN: RO00BANK0000000000
                </td>
                <td class="box">
                    <strong>Employee</strong><br>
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
                <th>Worked Days</th>
                <th>Paid Leave</th>
                <th>Unpaid Leave</th>
            </tr>
            <tr>
                <td>{{ $payroll->workedhours / 8 }}</td>
                <td>{{ $payroll->paidleavedays ?? 0 }}</td>
                <td>{{ $payroll->unpaidleavedays ?? 0 }}</td>
            </tr>
        </table>
    </div>

    {{-- EARNINGS --}}
    <div class="section">
        <div class="section-title">Brut Salary</div>
        <table>
            <tr>
                <th>Description</th>
                <th class="right">Amount</th>
            </tr>

            <tr>
                <td>Base Salary</td>
                <td class="right">{{ number_format($user->salary, 2) }}</td>
            </tr>

            @if(isset($payroll->earnings))
                @foreach($payroll->earnings as $e)
                    <tr>
                        <td>{{ $e->type->name ?? 'Earning' }}</td>
                        <td class="right">{{ number_format($e->amount, 2) }}</td>
                    </tr>
                @endforeach
            @endif

        </table>
    </div>

    {{-- BENEFITS --}}
    <div class="section">
        <div class="section-title">Benefits</div>
        <table>
            <tr>
                <th>Description</th>
                <th class="right">Amount</th>
            </tr>

            @if(isset($payroll->benefits))
                @foreach($payroll->benefits as $b)
                    <tr>
                        <td>{{ $b->type->name ?? 'Benefit' }}</td>
                        <td class="right">{{ number_format($b->amount, 2) }}</td>
                    </tr>
                @endforeach
            @endif

            <tr>
                <td class="total">Total Benefits</td>
                <td class="right total">{{ number_format($payroll->taxable_additions + $payroll->non_taxable_additions, 2) }}</td>
            </tr>
        </table>
    </div>

    {{-- DEDUCTIONS --}}
    <div class="section">
        <div class="section-title">Deductions</div>
        <table>
            <tr>
                <th>Description</th>
                <th class="right">Amount</th>
            </tr>

            @if(isset($payroll->deductions))
                @foreach($payroll->deductions as $d)
                    <tr>
                        <td>{{ $d->type->name ?? 'Deduction' }}</td>
                        <td class="right">-{{ number_format($d->amount, 2) }}</td>
                    </tr>
                @endforeach
            @endif

            <tr>
                <td class="total">Total Deductions</td>
                <td class="right total">-{{ number_format($payroll->deductions ?? 0, 2) }}</td>
            </tr>
        </table>
    </div>

    {{-- TAXES --}}
    <div class="section">
        <div class="section-title">Taxes</div>

        @php
            $cas = $payroll->gross * ($company->cas ?? 0);
            $cass = $payroll->gross * ($company->cass ?? 0);
            $taxable = $payroll->gross - ($cas + $cass);
            $tax = $taxable * ($company->tax ?? 0);
        @endphp

        <table>
            <tr>
                <th>Description</th>
                <th class="right">Amount</th>
            </tr>
            <tr>
                <td>CAS</td>
                <td class="right">{{ number_format($cas, 2) }}</td>
            </tr>
            <tr>
                <td>CASS</td>
                <td class="right">{{ number_format($cass, 2) }}</td>
            </tr>
            <tr>
                <td>Income Tax</td>
                <td class="right">{{ number_format($tax, 2) }}</td>
            </tr>
        </table>
    </div>

    {{-- NET --}}
    <div class="section">
        <table>
            <tr class="total">
                <td>NET SALARY</td>
                <td class="right">{{ number_format($payroll->net, 2) }}</td>
            </tr>
        </table>
    </div>

    {{-- FOOTER --}}
    <div class="section" style="margin-top: 30px;">
        <table>
            <tr>
                <td style="text-align:center;">
                    ___________________<br>
                    Employer Signature
                </td>
                <td style="text-align:center;">
                    ___________________<br>
                    Employee Signature
                </td>
            </tr>
        </table>
    </div>

</div>
</body>
</html>