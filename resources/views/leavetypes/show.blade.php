@extends('layouts.app')

@section('content')

<title>{{ __('general.LeaveType') }}</title>

@if(Auth::user()->roleid == 'Admin' OR Auth::user()->roleid == 'HR')

    <div class="text-center text-light fs-4">{{ __('general.LeaveType_View') }}</div><hr>

    <div class="col-lg-4 offset-md-4 shadow p-2 mt-2 bg-body-tertiary rounded">

        <div class="col-sm-12 mb-4">
            <label class="form-label" for="typeName">{{ __('general.Name') }}</label>
            <input type="text" name="typename" id="typeName" class="form-control" aria-label="typeName" value="{{ $leavetypes->typename }}" disabled>
        </div>

        <div class="col-sm-12 mb-4">
            <label class="form-label" for="isPaid">{{ __('general.IsPaid') }}</label>
            <select class="form-select" name="ispaid" id="isPaid" aria-label="isPaid" disabled>
                @php
                    $ispaids = ['YES', 'NO'];
                @endphp
                @foreach ($ispaids as $ispaid)
                    <option value="{{ $ispaid }}" {{ $leavetypes->ispaid === $ispaid ? 'selected' : '' }}>{{ __('general.' . $ispaid) }}</option>
                @endforeach            
            </select>
        </div>

        <div class="col-sm-12 mb-4">
        <label class="form-label" for="isWorkingDay">{{ __('general.IsWorkingDay') }}</label>
        <select class="form-select" name="isworkingday" id="isWorkingDay" aria-label="isWorkingDay" disabled>
            @php
                $isworkingdays = ['YES', 'NO'];
            @endphp
            @foreach ($isworkingdays as $isworkingday)
                <option value="{{ $isworkingday }}" {{ $leavetypes->isworkingday === $isworkingday ? 'selected' : '' }}>{{ __('general.' . $isworkingday) }}</option>
            @endforeach            
        </select>
    </div>

        <a href="{{ route('leavetype.index') }}" class="btn btn-sm btn-success";>{{ __('general.Back_To_List') }}</a>

    </div>

</form>

@else
    <div class="badge bg-dark col-md-12" style="height: 2rem;">
      <h6>{{ __('general.Forbiden_Page_Access_User') }}</h6>
    </div>
@endif

@stop