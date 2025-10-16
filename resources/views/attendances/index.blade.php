@extends('layouts.app')

@php
use App\Models\Leave;
use Carbon\Carbon;
@endphp

@section('content')

@section('title', __('general.Attendance'))

<div class="container-fluid">
    <div class="card shadow">
        <div class="card-header bg-success">
            <div class="d-flex align-items-center gap-2 w-100">
                <button class="btn btn-md btn-outline-warning text-center" type="button" data-bs-toggle="collapse" data-bs-target="#collapseAttendance" aria-expanded="false" aria-controls="collapseAttendance">
                    <span><i class="bi bi-exclamation-circle-fill start-0 px-2 fs-6"></i></span>
                </button>
                <a href="{{ route('attendance.index') }}" class="btn btn-md btn-outline-warning">{{ __('general.All') }}</a>
                <form enctype="multipart/form-data" method="GET" action="{{ route('attendance.index') }}" class="d-flex gap-1 m-0 ms-auto">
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
                <div class="table-responsive">
                    @php
                        $filterYear = request('filteryear') ?: date('Y');
                        $filterMonth = request('filtermonth') ?: date('m');
                        $locale = app()->getLocale();
                        // Get number of days in the month
                        $daysInMonth = Carbon::create($filterYear, $filterMonth, 1)->daysInMonth;
                    @endphp

                    <div class="alert alert-secondary text-center fw-semibold" role="alert">
                        <h3>
                            {{ __('general.Attendance') }} 
                            <span class="text-success">
                                @if ($locale === 'ro')
                                    ({{ str_pad($filterMonth, 2, '0', STR_PAD_LEFT) }} - {{ $filterYear }})
                                @else
                                    ({{ $filterYear }} - {{ str_pad($filterMonth, 2, '0', STR_PAD_LEFT) }})
                                @endif
                            </span>
                        </h3>
                    </div>                    
                    <table class="table table-bordered align-middle text-center">
                        <thead class="table-light">
                            <tr>
                                <th>{{ __('general.Employee') }}</th>
                                @for ($day = 1; $day <= 31; $day++)
                                    <th>{{ $day }}</th>
                                @endfor
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($attendances as $attendance)
                                <tr>
                                    <td class="text-start fw-semibold">{{ $attendance->name }}</td>

                                    @for ($day = 1; $day <= 31; $day++)
                                        @php
                                            // Skip invalid dates (e.g., 31 in February)
                                            if (!checkdate($filterMonth, $day, $filterYear)) {
                                                continue;
                                            }
                                            // Build the full date for this day
                                            $date = Carbon::create($filterYear, $filterMonth, $day);
                                            $isWeekend = $date->isWeekend(); // true if Saturday or Sunday

                                            if ($isWeekend) {
                                                $status = 'Weekend';
                                            } else {
                                                // Only query DB for weekdays
                                                // Check if the user has an approved leave that includes this day
                                                $onLeave = Leave::where('userid', $attendance->id)
                                                    ->where('leavestatus', __('general.Leave_Status_Approved'))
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
                                                @case(__('general.Leave_Status_Approved'))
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