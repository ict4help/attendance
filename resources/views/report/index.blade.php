@extends('layouts.app_report')

@section('content')

<title>{{ __('general.Reports') }}</title>

@if(Auth::user()->roleid == 'Admin' OR Auth::user()->roleid == 'HR')

<div class="container">
    
    <table id="exportTable" class="table table-bordered table-hover table-condensed table-responsive {{ count($reports) > 0 ? 'datatable' : '' }} dt-select" style="height: auto; font-size: 14px;">
        <thead>
            <tr>
                <th>{{ __('general.Employee') }}</th>
                <th>{{ __('general.From') }}</th>
                <th>{{ __('general.Till') }}</th>
                <th>{{ __('general.Leave_Status') }}</th>
            </tr>
        </thead>
        
        <tbody>
            @if (count($reports) > 0)
                @foreach ($reports as $report)
                
                    <tr data-entry-id="{{ $report->id }}">
                        <td>{!! $report->leaveUserName['name'] ?? ''!!}</td>
                        <td>{{ $report->leavedatefrom }}</td>
                        <td>{{ $report->leavedateto }}</td>
                        <td>{{ $report->leavestatus }}</td>
                    </tr>                                            
                @endforeach
            @else
                <!-- <tr>
                    <td colspan="4">{{ __('general.No_Entries_in_Table') }}</td>
                </tr> -->
            @endif
        </tbody>
    </table>

</div>

@else
    <div class="badge bg-dark col-md-12" style="height: 2rem;">
      <h6>{{ __('general.Forbiden_Page_Access_User') }}</h6>
    </div>
@endif

@stop