@extends('layouts.app')

@section('content')

<title>{{ __('general.Department') }}</title>

<div class="col-md-3 offset-md-4 shadow p-2 mt-2 bg-body-tertiary rounded">
    <div class="input-group">
        <label class="input-group-text text-success" for="depName">{{ __('general.Department') }}</label>
        <input type="text" name="appname" id="depName" value="{{ $departments->depname }}" class="form-control" aria-label="depName" disabled="true">
    </div><br>
    <a href="{{ route('department.index') }}" class="btn btn-sm btn-success col-12";>{{ __('general.Back_To_List') }}</a>
</div>

@stop