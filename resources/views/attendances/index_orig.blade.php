@extends('layouts.app')

@section('content')

<?php use App\Models\Leave ?>
<?php use Carbon\Carbon; ?>

<title>{{ __('general.Attendance') }}</title>

<div class="container">
    <div class="card shadow">
        <div class="card-header" style="background: #3F4E5E;">
            <div class="d-flex align-items-center gap-2 w-100">
                <button class="btn btn-md btn-outline-warning text-center" type="button" data-bs-toggle="collapse" data-bs-target="#collapseAttendance" aria-expanded="false" aria-controls="collapseAttendance">
                    <span><i class="bi bi-exclamation-circle-fill start-0 px-2 fs-6"></i></span>
                </button>
                <a href="{{ route('attendance.showAll') }}" class="btn btn-md btn-outline-warning">{{ __('general.All') }}</a>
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
                <table id="example" class="table table-striped table-bordered table-hover table-condensed table-responsive text-start {{ count($attendances) > 0 ? 'datatable' : '' }} dt-select" style="width: 100%; font-size: 14px;">
                    <thead>
                        <tr>
                            <th>{{ __('general.Employee') }}</th>
                            <th>{{ __('general.From_Time') }}</th>
                            <th>{{ __('general.Till') }}</th>
                            <th data-toggle="tooltip" title="{{ __('general.Leave_Status') }}">{{ __('general.Leave_Status') }}</th>
                        </tr>
                    </thead>
                    
                    <tbody>
                        @if (count($attendances) > 0)
                            @foreach ($attendances as $attendance)
                            
                                <tr data-entry-id="{{ $attendance->id }}">
                                    <td>{!! $attendance->leaveUserName['name'] ?? ''!!}</td>
                                    <td>{{ $attendance->leavedatefrom }}</td>
                                    <td>{{ $attendance->leavedateto }}</td>
                                    <td>{{ $attendance->leavestatus }}</td>
                                </tr>                                            
                            @endforeach
                        @else
                        @endif
                    </tbody>
                </table>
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