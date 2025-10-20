<div class="row p-2 text-center text-light fs-4">
    {{ __('general.Working_Days_This_Month') }}
</div><hr style="color: white;">

<div class="card shadow mb-3 p-3">
  <div class="input-group bg-secondary mb-3 p-1 rounded" style="height: 2rem;">
    <span class="badge p-1 fs-6">{{ __('general.Holidays') }}</span><input type="text" value="{{ $holidayscount1 }}" class="form-control rounded text-center" disabled="true">

    <span class="badge p-1 fs-6 ms-3">{{ __('general.Working_Days_This_Month') }}</span><input type="text" value="{{ $workdays }}" class="form-control rounded text-center" disabled="true">
  </div>
  <div class="card-body">
    <div class="row">
    @if (count($holidays) > 0)
        @foreach ($holidays as $holiday)
            <div class="card col-6 mb-3 shadow p-2 bg-body-tertiary rounded">
                <div class="input-group">
                    <input type="text" value="{{ $holiday->freeday }}" class="form-control" disabled="true">
                </div>
            </div>
        @endforeach
    @else
    @endif
    </div>
  </div>
</div>