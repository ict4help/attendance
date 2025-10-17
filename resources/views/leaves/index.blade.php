@extends('layouts.app')

@php
use App\Models\Leave;
use Carbon\Carbon;
@endphp

@section('content')

@section('title', __('general.Leave'))

<div class="">
    <div class="card shadow">
        <div class="card-header" style="background: #3F4E5E;">
            <div class="d-flex align-items-center gap-2 w-100">
                <a href="{{ route('leave.create') }}" class="btn btn-md btn-outline-warning">{{ __('general.Create') }}</a>
                <button class="btn btn-md btn-outline-warning text-center" type="button" data-bs-toggle="collapse" data-bs-target="#collapseLeave" aria-expanded="false" aria-controls="collapseLeave">
                    <span><i class="bi bi-exclamation-circle-fill start-0 px-2 fs-6"></i></span>
                </button>
                <a href="{{ route('leave.leaveAll') }}" class="btn btn-md btn-outline-warning">{{ __('general.All') }}</a>
                <form enctype="multipart/form-data" method="GET" action="{{ route('leave.index') }}" class="d-flex gap-1 m-0 ms-auto" style="display: inline;">
                    @csrf
                    <input type="text" name="filteryear" id="filteryear" class="form-control text-center" placeholder="{{ __('general.Example') }} {{ date('Y') }}">
                    <input type="text" name="filtermonth" id="filtermonth" class="form-control text-center" placeholder="{{ __('general.Example') }} {{ date('m') }}">
                    <button class="btn btn-md btn-outline-warning" type="submit" style="width: auto;"><i class="bi bi-search"></i></button>
                </form>
            </div>
            <div class="collapse mt-2 text-white" id="collapseLeave">
                {{ __('general.Attendance_All_Description') }}
            </div>
        </div>

        <div class="card-body ms-2">
            <table id="example" class="table table-striped table-bordered table-hover table-condensed table-responsive text-start dt-select" style="width: 100%; font-size: 14px;">
                <thead>
                    <tr class="text-bg-secondary">
                        <th>{{ __('general.Employee') }}</th>
                        <th>{{ __('general.Leave_Type_Name') }}</th>
                        <th>{{ __('general.Leave_Status') }}</th>
                        <th>{{ __('general.Leave_Reason') }}</th>
                        <th>{{ __('general.Leave_From') }}</th>
                        <th>{{ __('general.Leave_To') }}</th>
                        <th>{{ __('general.Total') }} {{ __('general.Days') }}</th>
                        <th>{{__('general.Options') }}</th>
                    </tr>
                </thead>
                
                <tbody>
                    @foreach ($filterMonths as $filterMonth)
                        @php
                            if ($filterYear != null OR $filterMonth != null) {
                                $leaves = Leave::where('userid', Auth::user()->id)->orderBy('id', 'desc')->whereYear('leavedatefrom', date($filterYear))->orWhereMonth('leavedatefrom', date($filterMonth))->orderBy('id', 'desc')->get();
                            }else{
                                if (Auth::user()->roleid == "Admin" OR Auth::user()->roleid == "HR") {
                                    $leaves = Leave::orderBy('id', 'desc')->whereYear('leavedatefrom', date('Y'))->whereMonth('leavedatefrom', date('m'))->get();
                                }else{
                                    $leaves = Leave::where('userid', Auth::user()->id)->orderBy('id', 'desc')->whereYear('leavedatefrom', date('Y'))->whereMonth('leavedatefrom', date('m'))->get();
                                }
                            }
                        @endphp
                        @foreach ($leaves as $leave)
                        
                            <tr data-entry-id="{{ $leave->id }}">
                                <td>{!! $leave->leaveUserName['name'] ?? ''!!}</td>
                                <td>{!! $leave->leaveType['typename'] ?? ''!!}</td>
                                <td>{{ $leave->leavestatus }}</td>
                                <td>{{ \Illuminate\Support\Str::limit($leave->reason, 30) }}</td>
                                <td>{{ $leave->leavedatefrom }}</td>
                                <td>{{ $leave->leavedateto }}</td>
                                @php
                                $leavedayscountfrom = Carbon::parse($leave->leavedatefrom);
                                $leavedateto = Carbon::parse($leave->leavedateto)->addSecond();
                                $leavedayscount = $leavedayscountfrom->diffInDays($leavedateto);
                                @endphp
                                <td>{{ $leavedayscount }}</td>
                                <td>
                                    @if (Auth::user()->roleid == "Admin" OR Auth::user()->roleid == "HR")
                                    N/A
                                    @else
                                        <a href="{{ route('leave.show',[$leave->id]) }}" class="btn btn-sm btn-outline-info" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="{{__('general.View')}}"><i class="bi bi-binoculars"></i></img></a>
                                        <a href="{{ route('leave.edit',[$leave->id]) }}"  class="btn btn-sm btn-outline-success" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="{{__('general.Edit')}}"><i class="bi bi-pencil-square"></i></a>
                                        <form method="POST" action="{{ route('leave.destroy',[$leave->id]) }}" style="display: inline;" onclick="return confirm('{{__('general.Delete_Confirm')}}');">
                                        @csrf
                                        @method ('DELETE')
                                        <button class="btn btn-sm btn-outline-danger" type="submit" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="{{__('general.Delete')}}"><i class="bi bi-trash3-fill"></i></img></button>
                                        </form>
                                    @endif
                                </td>
                            </tr>                                            
                        @endforeach
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

@stop

@section('javascript')

    <script>
        window._token = '{{ csrf_token() }}';
        window.route_mass_crud_entries_destroy = '{{ route('leave.mass_destroy') }}';
    </script>

@endsection