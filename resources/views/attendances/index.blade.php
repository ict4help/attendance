@extends('layouts.app')

@php
use App\Models\Leave;
use Carbon\Carbon;
@endphp

@section('content')

@section('title', __('general.Attendance'))

<div class="">
    <div class="card shadow">
        <div class="card-header" style="background: #3F4E5E;">
            <div class="d-flex align-items-center gap-2 w-100">
                <button class="btn btn-md btn-outline-warning text-center" type="button" data-bs-toggle="collapse" data-bs-target="#collapseAttendance" aria-expanded="false" aria-controls="collapseAttendance">
                    <span><i class="bi bi-exclamation-circle-fill start-0 px-2 fs-6"></i></span>
                </button>
                <label class="form-control bg-transparent text-light text-center">{{ __('general.Attendance') }}</label>
                <form enctype="multipart/form-data" method="GET" action="{{ route('attendance-main.index') }}" class="d-flex gap-1 m-0 ms-auto">
                    @csrf
                    <input type="text" name="filteryear" id="filteryear" class="form-control text-center" placeholder="{{ date('Y') }}" required>
                    <input type="text" name="filtermonth" id="filtermonth" class="form-control text-center" placeholder="{{ date('m') }}">
                    <button class="btn btn-md btn-outline-warning" type="submit" style="width: auto;"><i class="bi bi-search"></i></button>
                </form>
            </div>
            <div class="collapse mt-2 text-white" id="collapseAttendance">
                {{ __('general.Attendance_All_Description') }}
            </div>
        </div>
        @php
            $selectedMonth = $filterMonths[0]; // first and only selected month
            $daysInMonth = Carbon::create($filterYear, $selectedMonth, 1)->daysInMonth;
        @endphp
        <div class="card-body">
            <div class="p-3">    
                    <table id="example" class="table table-striped table-bordered table-hover table-condensed table-responsive text-start dt-select" style="width: 100%; font-size: 14px;">
                        <thead class="table-light">
                            <tr>
                                <th>{{ __('general.Employee') }}</th>
                                <th>{{ __('general.Year') }}</th>
                                <th>{{ __('general.Month') }}</th>
                                @for ($day = 1; $day <= $daysInMonth; $day++)
                                    <th>{{ $day }}</th>
                                @endfor
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($filterMonths as $filterMonth)

                                @foreach ($allLeaves as $emp_code => $userLeaves)
                                    @php
                                        $user = $userLeaves->first()->user;
                                        $userName = $user->name ?? 'Unknown';

                                        // Only leaves for this month
                                        $monthLeaves = $userLeaves->filter(fn($leave) => $leave->leavedatefrom->month == $filterMonth);
                                    @endphp

                                    @if ($monthLeaves->isNotEmpty())
                                        <tr>
                                            <td class="fw-semibold">{{ $userName }}</td>
                                            <td class="fw-semibold">{{ $filterYear }}</td>
                                            <td class="fw-semibold">{{ $filterMonth }}</td>

                                            @for ($day = 1; $day <= $daysInMonth; $day++)
                                                @php
                                                    $date = Carbon::create($filterYear, $filterMonth, $day);
                                                    $isWeekend = $date->isWeekend();

                                                    $leave = $monthLeaves->first(fn($leave) => $date->between($leave->leavedatefrom, $leave->leavedateto));

                                                    $status = $isWeekend ? 'Weekend' : optional($leave)->leavestatus ?? 'None';
                                                @endphp

                                                <td>
                                                    @switch($status)
                                                        @case('Approved')
                                                            <span class="badge bg-danger" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="{{ optional($leave->type)->typename }}">✘</span>
                                                            @break
                                                        @case('Weekend')
                                                            <span class="text-muted">-</span>
                                                            @break
                                                        @default
                                                            <span class="text-muted">✔</span>
                                                    @endswitch
                                                </td>
                                            @endfor
                                        </tr>
                                    @endif

                                @endforeach
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

@stop

@section('javascript')

    <script>
        window._token = '{{ csrf_token() }}';
        window.route_mass_crud_entries_destroy = '{{ route('attendance.mass_destroy') }}';
    </script>

@endsection