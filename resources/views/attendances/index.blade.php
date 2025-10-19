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
                <a href="{{ route('attendance.showAll') }}" class="btn btn-md btn-outline-warning">{{ __('general.All') }}</a>
                <form enctype="multipart/form-data" method="GET" action="{{ route('attendance-main.index') }}" class="d-flex gap-1 m-0 ms-auto">
                    @csrf
                    <input type="text" name="filteryear" id="filteryear" class="form-control text-center" placeholder="{{ __('general.Year') }} {{ date('Y') }}">
                    <input type="text" name="filtermonth" id="filtermonth" class="form-control text-center" placeholder="{{ __('general.Month') }} {{ date('m') }}">
                    <button class="btn btn-md btn-outline-warning" type="submit" style="width: auto;"><i class="bi bi-search"></i></button>
                </form>
            </div>
            <div class="collapse mt-2 text-white" id="collapseAttendance">
                {{ __('general.Attendance_All_Description') }}
            </div>
        </div>
        <div class="card-body">
            <div class="p-3">    
                    <table id="example" class="table table-striped table-bordered table-hover table-condensed table-responsive text-start dt-select" style="width: 100%; font-size: 14px;">
                        <thead class="table-light">
                            <tr>
                                <th>{{ __('general.Employee') }}</th>
                                <th>{{ __('general.Year') }}</th>
                                <th>{{ __('general.Month') }}</th>
                                @for ($day = 1; $day <= 31; $day++)
                                    <th>{{ $day }}</th>
                                @endfor
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($filterMonths as $filterMonth)
                                @php
                                    if(Auth::user()->roleid == 'Admin' OR Auth::user()->roleid == 'HR') {
                                        $attendances = Leave::where('leavestatus', 'Approved')->whereYear('leavedatefrom', $filterYear)->whereMonth('leavedateto', $filterMonth)->orderBy('id', 'desc')->get();
                                    }
                                    elseif(Auth::user()->roleid == 'Manager') {
                                        $attendances = Leave::where('userdepid', Auth::user()->depid)->where('leavestatus', 'Approved')->whereYear('leavedatefrom', $filterYear)->whereMonth('leavedateto', $filterMonth)->orderBy('id', 'desc')->get();
                                    }
                                    else {
                                        $attendances = Leave::where('userid', Auth::user()->id)->where('leavestatus', 'Approved')->whereYear('leavedatefrom', $filterYear)->whereMonth('leavedateto', $filterMonth)->orderBy('id', 'desc')->get();
                                    }
                                @endphp
                                @foreach ($attendances as $attendance)
                                    <tr>
                                        <td class="text-start fw-semibold">{!! $attendance->leaveUserName['name'] !!}</td>
                                        <td class="text-start fw-semibold">{{ $filterYear }}</td>
                                        <td class="text-start fw-semibold">{{ $filterMonth }}</td>

                                        @for ($day = 1; $day <= 31; $day++)
                                            @php
                                                // Build the full date for this day
                                                $date = Carbon::create($filterYear, $filterMonth, $day);
                                                $isWeekend = $date->isWeekend(); // true if Saturday or Sunday

                                                if ($isWeekend) {
                                                    $status = 'Weekend';
                                                } else {
                                                    // Only query DB for weekdays
                                                    // Check if the user has an approved leave that includes this day
                                                    $onLeave = Leave::where('userid', $attendance->leaveUserName['id'])
                                                        ->where('leavestatus', 'Approved')
                                                        ->whereYear('leavedatefrom', $filterYear)
                                                        ->whereMonth('leavedatefrom', $filterMonth)
                                                        ->whereDate('leavedatefrom', '<=', $date->format('Y-m-d'))
                                                        ->whereDate('leavedateto', '>=', $date->format('Y-m-d'))
                                                        ->first();

                                                    // Determine the status
                                                    $status = $onLeave->leavestatus ?? 'None';
                                                }
                                            @endphp

                                            <td>
                                                @switch($status)
                                                    @case('Approved')
                                                        <span class="badge bg-danger">✘</span>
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