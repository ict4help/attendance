@extends('layouts.app')

@section('content')

<title>{{ __('general.LeaveType_View') }}</title>

@if(Auth::user()->roleid == 'Admin' OR Auth::user()->roleid == 'HR')

<div class="container shadow p-2 mt-2 bg-body-tertiary rounded">
    <div class="input-group p-1">
        <a href="{{ route('leavetype.create') }}" class="btn btn-sm btn-outline-success input-group-text" style="height: 2.5rem;">{{ __('general.Create') }}</a>
        <label class="form-control bg-success text-light text-center" style="height: 2.5rem;">{{ __('general.LeaveTypes') }}</label>
        <a href="{{ route('leavetype.create') }}" class="btn btn-sm btn-outline-success input-group-text">{{ __('general.Create') }}</a>
    </div><br>

    <div class="p-3">
        <table id="example" class="table table-striped table-bordered table-hover table-condensed table-responsive text-start {{ count($leavetypes) > 0 ? 'datatable' : '' }} dt-select" style="width: 100%; font-size: 14px;">
            <thead>
                <tr>
                    <th>{{ __('general.Leave_Type_Name') }}</th>
                    <th>{{__('general.Options') }}</th>
                </tr>
            </thead>
            
            <tbody>
                @if (count($leavetypes) > 0)
                    @foreach ($leavetypes as $leavetype)
                    
                        <tr data-entry-id="{{ $leavetype->id }}">
                            <td>{!! $leavetype->typename !!}</td>
                            <td>
                            <a href="{{ route('leavetype.show',[$leavetype->id]) }}" class="btn btn-sm btn-outline-info" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="{{ __('general.View') }}" style="width: auto;"><img src="{{route('uploadIcon.getIconDashboard', ['list-view-16.ico'])}}"></img></a>
                            <a href="{{ route('leavetype.edit',[$leavetype->id]) }}" class="btn btn-sm btn-outline-success" style="width: auto;"><img src="{{route('uploadIcon.getIconDashboard', ['edit-property-16.ico'])}}"></img></a>
                            <form method="POST" action="{{ route('leavetype.destroy',[$leavetype->id]) }}" style="display: inline;" onclick="return confirm('{{__('general.Delete_Confirm')}}');">
                            @csrf
                            @method ('DELETE')
                            <button class="btn btn-sm btn-outline-danger" type="submit" style="width: auto;"><img src="{{route('uploadIcon.getIconDashboard', ['delete-16.ico'])}}"></img></button>
                            </form>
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

@else
    <div class="badge bg-dark col-md-12" style="height: 2rem;">
      <h6>{{ __('general.Forbiden_Page_Access_User') }}</h6>
    </div>
@endif

@stop

@section('javascript')

    <script>
        window._token = '{{ csrf_token() }}';
        window.route_mass_crud_entries_destroy = '{{ route('leavetype.mass_destroy') }}';
    </script>

@endsection