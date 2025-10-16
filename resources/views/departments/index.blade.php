@extends('layouts.app')

@section('content')

<title>{{ __('general.Departments_View') }}</title>

@if(Auth::user()->roleid == 'Admin' OR Auth::user()->roleid == 'HR')

<div class="container shadow p-2 mt-2 bg-body-tertiary rounded">

    <div class="input-group p-1">
        <a href="{{ route('department.create') }}" class="btn btn-sm btn-outline-success input-group-text">{{ __('general.Create') }}</a>
        <!-- <a class="bg-success text-light text-center mt-1">{{ __('general.Departments_View') }}</a> -->
        <label class="form-control bg-success text-light text-center">{{ __('general.Departments') }}</label>
        <a href="{{ route('department.create') }}" class="btn btn-sm btn-outline-success input-group-text">{{ __('general.Create') }}</a>
    </div><br>

    <div class="input-group p-1 justify-content-center">
        @if (count($departments) > 0)
            @foreach ($departments as $department)
                <div class="card ms-3 mb-3 shadow p-2 bg-body-tertiary rounded">
                    <div class="input-group">
                        <label class="input-group-text text-success" for="depName">{{ __('general.Department') }}</label>
                        <input type="text" name="appname" id="depName" value="{{ $department->depname }}" class="form-control" aria-label="depName" disabled="true">
                    </div>
                    <div class="input-group">
                        <a href="{{ route('department.show',[$department->id]) }}" class="btn btn-sm btn-outline-info" style="width: auto;"><img src="{{route('uploadIcon.getIconDashboard', ['list-view-16.ico'])}}"></img></a>
                        <a href="{{ route('department.edit',[$department->id]) }}" class="btn btn-sm btn-outline-success" style="width: auto;"><img src="{{route('uploadIcon.getIconDashboard', ['edit-property-16.ico'])}}"></img></a>
                        <form method="POST" action="{{ route('department.destroy',[$department->id]) }}" style="display: inline;" onclick="return confirm('{{__('general.Delete_Confirm')}}');">
                        @csrf
                        @method ('DELETE')
                        <button class="btn btn-sm btn-outline-danger" type="submit" style="width: auto;"><img src="{{route('uploadIcon.getIconDashboard', ['delete-16.ico'])}}"></img></button>
                        </form>
                    </div>
                </div>
            @endforeach
        @else
            <!-- <div colspan="4">{{ __('general.No_Entries_in_Table') }}</div> -->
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