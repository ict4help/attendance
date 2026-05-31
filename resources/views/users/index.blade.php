@extends('layouts.app')

@section('content')

@section('title', __('general.User'))

@if(Auth::user()->roleid == 'Admin' OR Auth::user()->roleid == 'HR')

<div class="card shadow">
    <div class="card-header" style="background: #3F4E5E;">
        <div class="d-flex align-items-center gap-2 w-100">
            <button class="btn btn-sm btn-outline-warning text-center" type="button" style="height: 2.5rem;" data-bs-toggle="collapse" data-bs-target="#collapseUsers" aria-expanded="false" aria-controls="collapseUsers">
                <span><i class="bi bi-exclamation-circle-fill start-0 px-2 fs-6"></i></span>
            </button>
            <a href="{{ route('user.create') }}" class="btn btn-sm btn-outline-warning input-group-text">{{ __('general.Create') }}</a>
            <label class="form-control bg-transparent text-light text-center">{{ __('general.Users') }}</label>
            <a href="{{ route('user.create') }}" class="btn btn-sm btn-outline-warning input-group-text">{{ __('general.Create') }}</a>
        </div>
        <div class="collapse" id="collapseUsers">
            {{ __('general.User_HR_Description') }}
        </div>
    </div>

    <div class="card-body p-3">
        <table id="example" class="table table-striped table-bordered table-hover table-condensed table-responsive text-start {{ count($users) > 0 ? 'datatable' : '' }} dt-select" style="width: 100%; font-size: 14px;">
            <thead>
                <tr>
                    <th>{{ __('ID') }}</th>
                    <th>{{ __('general.Name') }}</th>
                    <th>{{ __('general.User_Code') }}</th>
                    <th>{{ __('general.Department') }}</th>
                    <th>{{ __('general.User_Email') }}</th>
                    <th>{{ __('general.Role') }}</th>
                    <th>{{ __('general.Status') }}</th>
                    <th>{{ __('general.Salary') }}</th>
                    <th>{{ __('general.Birthday') }}</th>
                    <th>{{ __('general.Vacation') }}</th>                    
                    <th>{{ __('general.Person_Care') }}</th>
                    <th>{{ __('general.Child_Study') }}</th>
                    <th>{{ __('general.Created_By') }}</th>
                    <th>{{ __('general.Updated_By') }}</th>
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
                            <td>{!! $user->departments['name'] ?? '' !!}</td>
                            <td>{!! $user->email !!}</td>
                            <td>{!! $user->roleid !!}</td>
                            <td>{!! __('general.' . $user->status) !!}</td>
                            <td>{!! $user->salary !!}</td>
                            <td>{!! $user->birthday !!}</td>
                            <td>{!! $user->vacation !!}</td>
                            <td>{!! $user->pers_care !!}</td>
                            <td>{!! $user->child_study !!}</td>
                            <td>{!! $user->createdUser['name'] ?? '' !!}</td>
                            <td>{!! $user->updatedUser['name'] ?? '' !!}</td>
                            <td>
                                <a href="{{ route('user.show',[$user->id]) }}" class="btn btn-sm btn-outline-secondary" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="{{ __('general.View') }}"><i class="bi bi-binoculars"></i></a>
                                <a href="{{ route('user.edit',[$user->id]) }}" class="btn btn-sm btn-outline-success" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="{{ __('general.Edit') }}"><i class="bi bi-pencil-square"></i></a>
                                <form method="POST" action="{{ route('user.destroy',[$user->id]) }}" style="display: inline;" onclick="return confirm('{{__('general.Delete_Confirm')}}');">
                                @csrf
                                @method ('DELETE')
                                    <button class="btn btn-sm btn-outline-danger" type="submit" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="{{ __('general.Delete') }}"><i class="bi bi-trash3-fill"></i></button>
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