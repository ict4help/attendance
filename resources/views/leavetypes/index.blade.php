@extends('layouts.app')

@section('content')

<title>{{ __('general.LeaveType_View') }}</title>

<div class="card shadow">
    <div class="card-header" style="background: #3F4E5E;">
        <div class="d-flex align-items-center gap-2 w-100">
            <a href="{{ route('leavetype.create') }}" class="btn btn-sm btn-outline-warning input-group-text">{{ __('general.Create') }}</a>
            <label class="form-control bg-transparent text-light text-center">{{ __('general.LeaveType_View') }}</label>
            <a href="{{ route('leavetype.create') }}" class="btn btn-sm btn-outline-warning input-group-text">{{ __('general.Create') }}</a>
        </div>
    </div>

    <div class="input-group p-3 justify-content-center">
        @if (count($leavetypes) > 0)
            @foreach ($leavetypes as $leavetype)
                <div class="card ms-3 mb-3 shadow p-2 bg-body-tertiary rounded">
                    <div class="input-group">
                        <label class="input-group-text text-success" for="typeName">{{ __('general.Name') }}</label>
                        <input type="text" name="typename" id="typeName" value="{{ $leavetype->typename }}" class="form-control" aria-label="typeName" disabled>
                    </div>
                    <div class="input-group">
                        <label class="input-group-text text-success" for="isPaid">{{ __('general.IsPaid') }}</label>
                        <input type="text" name="ispaid" id="isPaid" value="{{ __('general.' . $leavetype->ispaid) }}" class="form-control" aria-label="isPaid" disabled>
                    </div>
                    <div class="input-group">
                        <label class="input-group-text text-success" for="isWorkingDay">{{ __('general.IsWorkingDay') }}</label>
                        <input type="text" name="isworkingday" id="isWorkingDay" value="{{ __('general.' . $leavetype->isworkingday) }}" class="form-control" aria-label="isWorkingDay" disabled>
                    </div>
                    <div class="input-group p-1 mt-2">
                        <a href="{{ route('leavetype.show',[$leavetype->id]) }}" class="btn btn-sm btn-outline-secondary" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="{{__('general.View')}}"><i class="bi bi-binoculars"></i></a>
                        <a href="{{ route('leavetype.edit',[$leavetype->id]) }}" class="btn btn-sm btn-outline-success ms-1" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="{{ __('general.Edit') }}"><i class="bi bi-pencil-square"></i></a>
                        <form method="POST" action="{{ route('leavetype.destroy',[$leavetype->id]) }}" style="display: inline;" onclick="return confirm('{{__('general.Delete_Confirm')}}');">
                        @csrf
                        @method ('DELETE')
                            <button class="btn btn-sm btn-outline-danger ms-1" type="submit" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="{{ __('general.Delete') }}"><i class="bi bi-trash3-fill"></i></button>
                        </form>
                    </div>
                </div>
            @endforeach
        @else
        @endif
    </div>
</div>

@stop

@section('javascript')

    <script>
        window._token = '{{ csrf_token() }}';
        window.route_mass_crud_entries_destroy = '{{ route('leavetype.mass_destroy') }}';
    </script>

@endsection