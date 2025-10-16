<?php 
use Carbon\Carbon;
use App\Models\Holiday;
use App\Models\Leave;
?>

<div class="card shadow mb-3 p-3">
    <div class="input-group bg-secondary mb-3 p-1 rounded" style="height: 2rem;">
        <span class="badge p-1 fs-6">{{ __('general.Attendance') }} - {{ __('general.Leaves_This_Month') }}</span>
    </div>
    <div class="p-3">
        <table id="example" class="table table-bordered table-hover table-condensed table-responsive {{ count($attendances) > 0 ? 'datatable' : '' }} dt-select" style="width: 100%; font-size: 14px;">
            <thead>
                <tr class="shadow text-bg-secondary rounded">
                    <th>{{ __('general.Name') }}</th>
                    <th>{{ __('general.From') }}</th>
                    <th>{{ __('general.To') }}</th>
                    <!-- <th>{{ __('general.Return_Job') }}</th> -->
                    <th data-toggle="tooltip" title="{{ __('general.Leave_Days_Long') }}">{{ __('general.Leave_Days') }}</th>
                    <th data-toggle="tooltip" title="{{ __('general.Work_Days_Long') }}">{{ __('general.Work_Days') }} Total</th>
                </tr>
            </thead>
            
            <tbody>
                @if (count($attendances) > 0)
                    @foreach ($attendances as $attendance)
                    
                        <tr data-entry-id="{{ $attendance->id }}">
                            <td>{!! $attendance->leaveUserName['name'] ?? ''!!}</td>
                            <td>{{ $attendance->leavedatefrom }}</td>
                            <td>{{ $attendance->leavedateto }}</td>
                            <!-- <td>{{ $attendance->returnjob }}</td> -->
                            <td>
                            <?php
                            $attendancedatefrom1 = Carbon::parse($attendance->leavedatefrom);
                            $freedays1 = $attendancedatefrom1->diffInDays($attendance->leavedateto) + 1;
                            ?>
                            {!! $attendance->leavedayscount !!}
                            </td>
                            <td>
                            <?php
                            $workdaysleave = Holiday::orderBy('id', 'desc')->whereYear('freeday', date('Y', strtotime($attendance->leavedatefrom)))->whereMonth('freeday', date('m', strtotime($attendance->leavedatefrom)))->value('workday');
                            $freedaysleave = Leave::orderBy('id', 'desc')->where('userdepid', Auth::user()->depid)->where('userid', $attendance->userid)->whereYear('leavedatefrom', date('Y', strtotime($attendance->leavedatefrom)))->whereMonth('leavedatefrom', date('m', strtotime($attendance->leavedatefrom)))->sum('leavedayscount');
                            /*$freedaysleave = Leave::orderBy('id', 'desc')->where('userid', $attendance->userid)->whereYear('leavedatefrom', date('Y', strtotime($attendance->leavedatefrom)))->whereMonth('leavedatefrom', date('m', strtotime($attendance->leavedatefrom)))->value('leavedayscount');*/
                            $workdaysleaveremain = $workdaysleave - $freedaysleave;
                            ?>                   
                            {!! $workdaysleaveremain !!}
                            </td>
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
</div>