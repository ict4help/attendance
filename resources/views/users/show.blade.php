@extends('layouts.app')

@section('content')

<title>{{ __('general.Users') }}</title>

@if(Auth::user()->roleid == 'Admin' OR Auth::user()->roleid == 'HR')

<div class="shadow p-2 mt-2 bg-white rounded">
    <div class="row p-3 justify-content-center">
        <table class="table table-bordered table-striped col">
            <tr>
                <th>{{ __('general.User_Name') }}</th>
                <td>{{ $users->name }}</td></tr>
                <th>{{ __('general.Birthday') }}</th>
                <td>{{ $users->birthday }}</td></tr>
                <tr><th>{{ __('general.User_Code') }}</th>
                <td>{{ $users->usercode }}</td></tr>
                <tr><th>{{ __('general.User_Email') }}</th>
                <td>{{ $users->email }}</td></tr>
                <tr><th>{{ __('general.Department') }}</th>
                <td>{!! $users->departments['name'] ?? ''!!}</td>
                <tr><th>{{ __('general.Salary') }}</th>
                <td>{{ $users->salary }}</td></tr>
                <tr><th>{{ __('general.Vacation') }}</th>
                <td>{{ $users->vacation }}</td></tr>
                <tr><th>{{ __('general.Person_Care') }}</th>
                <td>{{ $users->person_care }}</td></tr>
                <tr><th>{{ __('general.Child_Study') }}</th>
                <td>{{ $users->child_study }}</td></tr>
                <tr><th>{{ __('general.Role') }}</th>
                <td>{{ $users->roleid }}</td></tr>
                <tr><th>{{ __('general.Status') }}</th>
                <td>{{ __('general.' . $users->status) }}</td></tr>                
            </tr>
        </table>

        <div class="col text-center">
            <div class="col shadow">
                <img src="{{route('uploadIcon.getIconDashboard', ['user-256.ico'])}}"></img>
            </div>
        </div>
        <!-- {{ $users->name }} -->
        
  </div>
  <a href="{{ route('user.index') }}" class="btn btn-sm btn-success">{{ __('general.Back_To_List') }}</a>
</div>

@else
    <div class="badge bg-dark col-md-12" style="height: 2rem;">
      <h6>{{ __('general.Forbiden_Page_Access_User') }}</h6>
    </div>
@endif

@stop