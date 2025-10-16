@extends('layouts.app')

@section('content')

<title>{{ __('general.Users_View') }}</title>

@if(Auth::user()->roleid == 'Admin' OR Auth::user()->roleid == 'HR')

<div class="container shadow p-2 mt-2 bg-body-tertiary rounded">
    <div class="input-group p-1">
        <!-- <p class="d-inline-flex mt-2"> -->
          <button class="btn btn-sm btn-outline-dark text-center" type="button" style="height: 2.5rem;" data-bs-toggle="collapse" data-bs-target="#collapseUsers" aria-expanded="false" aria-controls="collapseUsers">
            <img src="{{route('uploadIcon.getIconDashboard', ['importance-20.png'])}}" class="start-0 px-2"></img>
          </button>
        <!-- </p> -->
        <div class="collapse" id="collapseUsers">
          <div class="card card-body">
            {{ __('general.User_HR_Description') }}
          </div>
        </div>
        <a href="{{ route('user.create') }}" class="btn btn-sm btn-outline-secondary input-group-text">{{ __('general.Create') }}</a>
        <!-- <a class="bg-secondary text-light text-center mt-1">{{ __('general.Departments_View') }}</a> -->
        <label class="form-control bg-secondary text-light text-center">{{ __('general.Users') }}</label>
        <a href="{{ route('user.create') }}" class="btn btn-sm btn-outline-secondary input-group-text">{{ __('general.Create') }}</a>
    </div><br>

    <div class="p-3">
        <table id="example" class="table table-striped table-bordered table-hover table-condensed table-responsive text-start {{ count($users) > 0 ? 'datatable' : '' }} dt-select" style="width: 100%; font-size: 14px;">
            <thead>
                <tr>
                    <th>{{ __('ID') }}</th>
                    <th>{{ __('general.Name') }}</th>
                    <th>{{ __('general.User_Code') }}</th>
                    <th>{{ __('general.Department') }}</th>
                    <th>{{ __('general.User_Email') }}</th>
                    <th>{{ __('general.User_Role') }}</th>
                    <th>{{ __('general.User_Satus') }}</th>
                    <th>{{__('general.Options') }}</th>
                </tr>
            </thead>
            
            <tbody>
                @if (count($users) > 0)
                    @foreach ($users as $user)
                    
                        <tr data-entry-id="{{ $user->id }}">
                            <td>{!! $user->id !!}</td>
                            <td>{!! $user->name !!}</td>
                            <td>{!! $user->usercode !!}</td>
                            <td>{!! $user->userDepartment['depname'] ?? '' !!}</td>
                            <td>{!! $user->email !!}</td>
                            <td>{!! $user->roleid !!}</td>
                            <td>{!! $user->userstatus !!}</td>
                            <td>
                            <a href="{{ route('user.show',[$user->id]) }}" class="btn btn-sm btn-outline-info" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="{{ __('general.View') }}" style="width: auto;"><img src="{{route('uploadIcon.getIconDashboard', ['list-view-16.ico'])}}"></img></a>
                            <a href="{{ route('user.edit',[$user->id]) }}" class="btn btn-sm btn-outline-secondary" style="width: auto;"><img src="{{route('uploadIcon.getIconDashboard', ['edit-property-16.ico'])}}"></img></a>
                            <!-- <form method="delete" action="{{ route('user.destroy', $user->id) }}" style="display: inline;" onclick="return confirm('Please confirm you want to delete the user {{$user->name}} ?');"> -->
                            <form method="POST" action="{{ route('user.destroy',[$user->id]) }}" style="display: inline;" onclick="return confirm('{{__('general.Delete_Confirm')}}');">
                            @csrf
                            @method ('DELETE')
                            <button class="btn btn-sm btn-outline-danger" type="submit" style="width: auto;"><img src="{{route('uploadIcon.getIconDashboard', ['delete-16.ico'])}}"></img></button>
                            </form>
                            </td>
                        </tr>                                            
                    @endforeach
                @else
                    <tr>
                        <td colspan="4">{{ __('general.No_Entries_in_Table') }}</td>
                    </tr>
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
        window.route_mass_crud_entries_destroy = '{{ route('user.mass_destroy') }}';
    </script>

@endsection