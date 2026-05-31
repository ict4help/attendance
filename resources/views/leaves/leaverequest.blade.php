@extends('layouts.app')

@php
use Carbon\Carbon;
@endphp

@section('content')

@section('title', __('general.Leave'))

@if(Auth::user()->roleid == 'User')
    <div class="badge bg-dark col-md-12" style="height: 2rem;">
      <h6>{{ __('general.Forbiden_Page_Access_HR') }}</h6>
    </div>
@else

<div class="text-center text-light fs-4">{{ __('general.Leave_Request') }}</div><hr>

<div class="card shadow">
    <div class="card-header" style="background: #3F4E5E;">
        <div class="d-flex align-items-center gap-2 w-100">
            <a href="{{ route('leave.create') }}" class="btn btn-md btn-outline-warning">{{ __('general.Create') }}</a>
            <a href="{{ route('leave.requestShowAll') }}" class="btn btn-md btn-outline-warning">{{ __('general.All') }}</a>     
            <form enctype="multipart/form-data" method="GET" action="{{ route('leave.leaveRequest') }}" class="d-flex gap-1 m-0 ms-auto" style="display: inline;">
            @csrf
                <input type="text" name="filteryear" id="filteryear" class="form-control text-center" placeholder="{{ __('general.Example') }} {{ date('Y') }}">
                <input type="text" name="filtermonth" id="filtermonth" class="form-control text-center" placeholder="{{ __('general.Example') }} {{ date('m') }}">
                <button class="btn btn-md btn-outline-warning" type="submit" style="width: auto;"><i class="bi bi-search"></i></button>
            </form>
        </div>
    </div>

    <div class="card-body ms-2">
        <table id="example" class="table table-striped table-bordered table-hover table-condensed table-responsive text-start {{ count($leaves) > 0 ? 'datatable' : '' }} dt-select" style="width: 100%; font-size: 14px;">
            <thead>
                <tr>
                    <th>{{ __('general.ID') }}</th>
                    <th>{{__('general.Options') }}</th>
                    <th>{{ __('general.Leave_User_Name') }}</th>
                    <th>{{ __('general.LeaveType') }}</th>
                    <th>{{ __('general.Leave_From') }}</th>
                    <th>{{ __('general.Leave_To') }}</th>
                    <th>{{ __('general.Total') }} {{ __('general.Days') }}</th>
                    <th>{{ __('general.Created_At') }}</th>                    
                </tr>
            </thead>
            
            <tbody>
                @if (count($leaves) > 0)
                    @foreach ($leaves as $leave)
                    
                        <tr data-entry-id="{{ $leave->id }}">
                            @if($leave->leavestatus == 'Pending')
                                <td class="bg-warning">{{ $leave->id }}</td>
                            @elseif($leave->leavestatus == 'Denied')
                                <td class="bg-danger">{{ $leave->id }}</td>
                            @else
                                <td>{{ $leave->id }}</td>                                
                            @endif
                            <td>
                                <form enctype="multipart/form-data" id="{{ $leave->id }}" method="POST" action="{{ route('leave.leaveRequestApproval', $leave->id) }}" style="display: inline;">
                                @csrf
                                    <select class="form-select" name="leavestatus" id="leaveStatus_{{ $leave->id }}" aria-label="leaveStatus" required>
                                    @php
                                        $leaveStatuses = ['Pending', 'Approved', 'Denied'];
                                    @endphp
                                    @foreach ($leaveStatuses as $status)
                                        <option value="{{ $status }}" {{ isset($leave) && $leave->leavestatus === $status ? 'selected' : '' }}>
                                            {{ __('general.' .$status) }}
                                        </option>
                                    @endforeach
                                </select>
                                    <input type="hidden" name="leave_id" value="{{ $leave->id }}">
                                    <button type="submit" id="submitBtn_{{ $leave->id }}" hidden></button>
                                </form>
                                <script>
                                    document.getElementById("leaveStatus_{{ $leave->id }}").addEventListener("change", function() {
                                        document.getElementById("submitBtn_{{ $leave->id }}").click();
                                    });
                                </script>
                            </td>
                            <td>{!! $leave->user['name'] ?? ''!!}</td>
                            <td>{!! $leave->type['typename'] ?? ''!!}</td>
                            <td>{{ $leave->leavedatefrom }}</td>
                            <td>{{ $leave->leavedateto }}</td>
                            @php
                            $leavedayscountfrom = Carbon::parse($leave->leavedatefrom);
                            $leavedateto = Carbon::parse($leave->leavedateto)->addSecond();
                            $leavedayscount = $leavedayscountfrom->diffInDays($leavedateto);
                            @endphp
                            <td>{{ $leavedayscount }}</td>
                            <td>{{ $leave->created_at }}</td>                            
                        </tr>                                            
                    @endforeach
                @else
                @endif
            </tbody>
        </table>
    </div>
</div>

@endif

@stop

@section('javascript')

    <script>
        window._token = '{{ csrf_token() }}';
        window.route_mass_crud_entries_destroy = '{{ route('leave.mass_destroy') }}';
    </script>

@endsection