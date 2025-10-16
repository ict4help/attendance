<div class="card shadow mb-3 p-1">
  <div class="input-group bg-secondary mb-3 p-1 rounded" style="height: 2rem;">
    <span class="badge p-1 fs-6">{{ __('general.Leaves_This_Month') }}</span>
  </div>
  <div class="card-body">
    <div class="row">
        @if (count($attendances) > 0)
            @foreach ($attendances as $attendance)
                <div class="card mb-3 shadow p-2 bg-body-tertiary rounded">
                    <div class="input-group">
                        <span class="badge text-bg-success">{{ __('general.From') }}</span><input type="text" value="{{ $attendance->leavedatefrom }}" class="form-control" disabled="true">
                        <span class="badge text-bg-success">{{ __('general.To') }}</span><input type="text" value="{{ $attendance->leavedateto }}" class="form-control" disabled="true">
                    </div>
                </div>
            @endforeach
        @else
        @endif
    </div>

    <div class="card">
      <div class="card-header bg-white">{{ __('general.Leaves') }}</div>
        <div class="card-body">                     
          <canvas id="myChartUserLeave"></canvas>
        </div>
      </div>&nbsp;
    </div>
    
  </div>
<div>