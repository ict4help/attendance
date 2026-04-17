@php
    use Carbon\Carbon;
    use App\Models\Holiday;
    use App\Models\Leave;
@endphp

<!-- <div class="row p-2 text-center fs-4">
    {{ __('general.Leaves_This_Month') }}
</div><hr> -->

<div class="card shadow text-dark mb-3 p-3">
    <!-- <div class="input-group bg-secondary mb-3 p-1 rounded" style="height: 2rem;">
        <span class="badge p-1 fs-6">{{ __('general.Attendance') }} - {{ __('general.Leaves_This_Month') }}</span>
    </div> -->
    <div class="p-3">
        <div class="table-responsive">
            <table id="exampleAttendance" class="table table-bordered table-hover table-condensed table-responsive {{ count($attendances) > 0 ? 'datatable' : '' }} dt-select" style="width: 100%; font-size: 14px;">
                <thead>
                    <tr class="shadow text-bg-secondary rounded">
                        <th>{{ __('general.Employee') }}</th>
                        <th>{{ __('general.From') }}</th>
                        <th>{{ __('general.To') }}</th>
                        <!-- <th>{{ __('general.Return_Job') }}</th> -->
                        <th data-toggle="tooltip" title="{{ __('general.Leave_Days_Long') }}">{{ __('general.Leave_Days') }}</th>
                        <th data-toggle="tooltip" title="{{ __('general.Work_Days_Long') }}">{{ __('general.Work_Days') }}</th>
                    </tr>
                </thead>
                
                <tbody>
                    @if (count($attendances) > 0)
                        @foreach ($attendances as $attendance)
                        
                            <tr data-entry-id="{{ $attendance->id }}">
                                <td>{!! $attendance->user['name'] ?? ''!!}</td>
                                <td>{{ $attendance->leavedatefrom }}</td>
                                <td>{{ $attendance->leavedateto }}</td>
                                <td>{{ $attendance->leavedayscount }}</td>
                                <td>
                                <?php
                                $workdaysleave = Holiday::orderBy('id', 'desc')->whereYear('freeday', date('Y', strtotime($attendance->leavedatefrom)))->whereMonth('freeday', date('m', strtotime($attendance->leavedatefrom)))->value('workday');
                                $workdaysleaveremain = $workdaysleave - $attendance->leavedayscount;
                                ?>                   
                                {!! $workdaysleaveremain !!}
                                </td>
                            </tr>                                            
                        @endforeach
                    @else
                    @endif
                </tbody>
            </table>
        </div>
    </div>
</div>