@extends('layouts.app')

@section('content')

<title>{{ __('general.Departments_View') }}</title>

@if(Auth::user()->roleid == 'Admin' OR Auth::user()->roleid == 'HR')

<div class="card shadow">
    <div class="card-header" style="background: #3F4E5E;">
        <div class="d-flex align-items-center gap-2 w-100">
            <a href="{{ route('department.create') }}" class="btn btn-sm btn-outline-warning input-group-text">{{ __('general.Create') }}</a>
            <label class="form-control bg-transparent text-light text-center">{{ __('general.Departments') }}</label>
            <a href="{{ route('department.create') }}" class="btn btn-sm btn-outline-warning input-group-text">{{ __('general.Create') }}</a>
        </div>
    </div>

    <div class="input-group p-3 justify-content-center">
        @if (count($departments) > 0)
            @foreach ($departments as $department)
                <div class="card ms-3 mb-3 shadow p-2 bg-body-tertiary rounded">
                    <div class="input-group">
                        <label class="input-group-text text-success" for="depName">{{ __('general.Department') }}</label>
                        <input type="text" name="appname" id="depName" value="{{ $department->depname }}" class="form-control" aria-label="depName" disabled="true">
                    </div>
                    <div class="input-group p-1 mt-2">
                        <a href="{{ route('department.show',[$department->id]) }}" class="btn btn-sm btn-outline-secondary" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="{{__('general.View')}}"><i class="bi bi-binoculars"></i></a>
                        <a href="{{ route('department.edit',[$department->id]) }}" class="btn btn-sm btn-outline-success ms-1" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="{{ __('general.Edit') }}"><i class="bi bi-pencil-square"></i></a>
                        <form method="POST" action="{{ route('department.destroy',[$department->id]) }}" style="display: inline;" onclick="return confirm('{{__('general.Delete_Confirm')}}');">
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

@else
    <div class="badge bg-dark col-md-12" style="height: 2rem;">
      <h6>{{ __('general.Forbiden_Page_Access_User') }}</h6>
    </div>
@endif

@stop

@section('javascript')

    <script>
        window._token = '{{ csrf_token() }}';
        window.route_mass_crud_entries_destroy = '{{ route('department.mass_destroy') }}';
    </script>

@endsection