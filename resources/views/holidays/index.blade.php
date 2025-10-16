@extends('layouts.app')

@section('content')

@section('title', __('general.Holidays_View'))

<div class="container">    
    <div class="card shadow">
        <div class="card-header" style="background: #3F4E5E;">
            <div class="d-flex align-items-center gap-2 w-100">
                <a href="{{ route('holiday.create') }}" class="btn btn-md btn-outline-warning">{{ __('general.Create') }}</a>
                <button class="btn btn-md btn-outline-warning text-center" type="button" style="height: 2.5rem;" data-bs-toggle="collapse" data-bs-target="#collapseHolidays" aria-expanded="false" aria-controls="collapseHolidays">
                <span><i class="bi bi-exclamation-circle-fill start-0 px-2 fs-6"></i></span>
                </button>
                <a href="{{ route('holiday.showAll') }}" class="btn btn-md btn-outline-warning">{{ __('general.All') }}</a>
                <form enctype="multipart/form-data" method="GET" action="{{ route('holiday.index') }}" class="d-flex gap-1 m-0 ms-auto" style="display: inline;">
                @csrf
                    <input type="text" name="filteryear" id="filteryear" class="form-control text-center" placeholder="{{ __('general.Example') }} {{ date('Y') }}">
                    <button class="btn btn-md btn-outline-warning" type="submit" style="width: auto;"><i class="bi bi-search"></i></button>
                </form>
            </div>
            <div class="collapse mt-2 text-white" id="collapseHolidays">
                {{ __('general.Holidays_Description') }}
            </div>
        </div>

        <div class="input-group p-1">
            @if (count($holidays) > 0)
                @foreach ($holidays as $holiday)
                    <div class="card mb-3 shadow p-2 bg-body-tertiary rounded ms-2" style="width: 10.5rem;">
                        <div class="input-group">
                            <input type="text" name="freeday" id="freeDay" value="{{ $holiday->freeday }}" class="form-control" aria-label="freeDay" disabled="true"><span class="badge text-bg-secondary">{{ $holiday->workday }}</span>
                        </div>
                        @if(Auth::user()->roleid == 'Admin' OR Auth::user()->roleid == 'HR')
                        <div class="input-group mt-2 gap-2">
                            <!-- <a href="{{ route('holiday.show',[$holiday->id]) }}" class="btn btn-sm btn-outline-info" style="width: auto;"><img src="{{route('uploadIcon.getIconDashboard', ['list-view-16.ico'])}}"></img></a> -->
                            <a href="{{ route('holiday.edit',[$holiday->id]) }}" class="btn btn-sm btn-outline-success" style="width: auto;"><img src="{{route('uploadIcon.getIconDashboard', ['edit-property-16.ico'])}}"></img></a>
                            <form method="POST" action="{{ route('holiday.destroy',[$holiday->id]) }}" style="display: inline;" onclick="return confirm('{{__('general.Delete_Confirm')}}');">
                            @csrf
                            @method ('DELETE')
                            <button class="btn btn-sm btn-outline-danger" type="submit" style="width: auto;"><img src="{{route('uploadIcon.getIconDashboard', ['delete-16.ico'])}}"></img></button>
                            </form>
                        </div>
                        @else
                        @endif
                    </div>
                @endforeach
            @else
                <div colspan="4">{{ __('general.No_Entries_in_Table') }}</div>
            @endif
        </div>
    </div>
</div>

@stop

@section('javascript')

    <script>
        window._token = '{{ csrf_token() }}';
        window.route_mass_crud_entries_destroy = '{{ route('holiday.mass_destroy') }}';
    </script>

@endsection