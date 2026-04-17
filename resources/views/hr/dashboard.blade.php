@extends('layouts.app')

@php
    use Carbon\Carbon;
    $currentMonth = Carbon::create($year, $month, 1)->format('Y-m');
@endphp

@section('title', __('general.Dashboard'))

@section('content')

@if(Auth::user()->roleid == 'Admin' OR Auth::user()->roleid == 'HR')
    
    <div class="text-center">
        <h1>HR Cost Dashboard ({{ $currentMonth }})</h1>

        <!-- 🔹 SUMMARY -->
        <div style="display:inline-flex; gap:20px;">
            <div><strong>Total Cost:</strong> {{ App\Helpers\FormatHelper::money($summary['total_cost']) }}</div>
            <div><strong>Salary:</strong> {{ App\Helpers\FormatHelper::money($summary['total_salary']) }}</div>
            <div><strong>Expenses:</strong> {{ App\Helpers\FormatHelper::money($summary['total_expenses']) }}</div>
        </div>
    </div>

    <hr>

    <!-- 🔹 COST BY DEPARTMENT -->
    <h3>Cost by Department</h3>
    <div class="row g-4 text-dark">
        @foreach($departments as $d)
            <div class="col-md-3">
                <div class="card">
                    <div class="p-2">{{ $d->department ?? 'N/A' }}<div class="float-end">{{ App\Helpers\FormatHelper::money($summary['total_cost']) }}</div></div>
                </div>
            </div>
        @endforeach
    </div>

    <hr>

    <div class="row g-4">
        <div class="col-md-6">
            <div class="row g-2">
                <div class="col-md-6 mb-4 p-3 shadow">

                    <!-- 🔹 COST BY TYPE -->
                    <h3>Top 10 Cost by Type</h3>
                    <ul>
                    @foreach($types as $t)
                        <li>{{ $t->name }} - {{ \App\Helpers\FormatHelper::money($t->total) }}</li>
                    @endforeach
                    </ul>
                </div>

                <div class="col-md-6 mb-4 p-3 shadow">

                    <!-- 🔹 TOP EMPLOYEES -->
                    <h3>Top 10 Employees Cost</h3>
                    <table border="1" cellpadding="10" style="width: 100%;">
                        <tr>
                            <th class="bg-secondary text-white">Name</th>
                            <th class="bg-secondary text-white">Total Cost</th>
                        </tr>
                    @foreach($users as $u)
                        <tr>
                            <td>{{ $u->name }}</td>
                            <td>{{ \App\Helpers\FormatHelper::money($u->total_cost) }}</td>
                        </tr>
                    @endforeach
                    </table>
                </div>
            </div>

            <div class="row">
                <div class="col-md-12 mb-4 p-3 shadow">

                    <!-- 🔹 TREND -->
                    <h3>Last 12 Months Trend</h3>
                    <ul>
                    @foreach($trend as $t)
                        <li>{{ $t->month }} - {{ \App\Helpers\FormatHelper::money($t->total) }}</li>
                    @endforeach
                    </ul>
                    <canvas id="trendChart" height="100"></canvas>
                </div>
            </div>

        </div>
        <div class="col-md-6">
            <div class="row g-2">
                <div class="col-md-6 mb-4 p-3 shadow">

                </div>

                <div class="col-md-6 mb-4 p-3 shadow">

                </div>
            </div>
        </div>
    </div>

@else
    <div class="badge bg-dark col-md-12" style="height: 2rem;">
        <h6>{{ __('general.Forbiden_Page_Access_User') }}</h6>
    </div>
@endif

@endsection

@section('javascript')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const labels = @json($trend->pluck('month'));
        const data = @json($trend->pluck('total'));

        new Chart(document.getElementById('trendChart'), {
            type: 'line',
            data: {
                labels: labels,
                datasets: [{
                    label: 'HR Cost Trend',
                    data: data,
                    borderWidth: 2,
                    fill: false,
                    tension: 0.3
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        display: true
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    </script>
@endsection