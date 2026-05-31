@extends('layouts.app')

@section('content')

@section('title', __('general.Contract_Annexes'))

@if(Auth::user()->roleid == 'Admin' OR Auth::user()->roleid == 'HR')

<div class="card shadow">
    <div class="card-header" style="background: #3F4E5E;">
        <div class="d-flex align-items-center gap-2 w-100">
            <button class="btn btn-sm btn-outline-warning text-center" type="button" style="height: 2.5rem;" data-bs-toggle="collapse" data-bs-target="#collapsecontractannexs" aria-expanded="false" aria-controls="collapsecontractannexs">
                <span><i class="bi bi-exclamation-circle-fill start-0 px-2 fs-6"></i></span>
            </button>
            <a href="{{ route('contractannex.create') }}" class="btn btn-sm btn-outline-warning input-group-text">{{ __('general.Create') }}</a>
            <label class="form-control bg-transparent text-light text-center">{{ __('general.Contract_Annexes') }}</label>
            <a href="{{ route('contractannex.create') }}" class="btn btn-sm btn-outline-warning input-group-text">{{ __('general.Create') }}</a>
        </div>
    </div>

    <div class="card-body p-3">
        <table id="example" class="table table-striped table-bordered table-hover table-condensed table-responsive text-start {{ count($contractannexes) > 0 ? 'datatable' : '' }} dt-select" style="width: 100%; font-size: 14px;">
            <thead>
                <tr>
                    <th>{{ __('ID') }}</th>
                    <th>{{ __('general.Contract') }} ID</th>
                    <th>{{ __('general.Contract') }} {{ __('general.Number') }}</th>
                    <th>{{ __('general.Start_Date') }}</th>
                    <th>{{ __('general.End_Date') }}</th>
                    <th>{{ __('general.Status') }}</th>
                    <th>{{ __('general.Salary') }}</th>
                    <th>{{ __('general.Currency') }}</th>
                    <th>{{ __('general.Hours_Per_Day') }}</th>
                    <th>{{ __('general.Vacation') }}</th>
                    <th>{{ __('general.Person_Care') }}</th>
                    <th>{{ __('general.Child_Study') }}</th>
                    <th>{{ __('general.Bonus_Fidelity') }}</th>
                    <th>{{ __('general.Bonus_Transport') }}</th>
                    <th>{{__('general.Options') }}</th>
                </tr>
            </thead>
            
            <tbody>
                @if (count($contractannexes) > 0)
                    @foreach ($contractannexes as $contractannex)
                    
                        <tr data-entry-id="{{ $contractannex->id }}">
                            <td>{!! $contractannex->id !!}</td>
                            <td>{!! $contractannex->contract_id !!}</td>
                            <td>{!! $contractannex->contract['contract_number'] ?? '' !!}</td>
                            <td>{!! $contractannex->start_date !!}</td>
                            <td>{!! $contractannex->end_date !!}</td>
                            <td>{!! __('general.' . $contractannex->status) !!}</td>
                            <td>@money($contractannex->base_salary)</td>
                            <td>{!! $contractannex->currency['currencyname'] ?? '' !!}</td>
                            <td>{!! $contractannex->hours_per_day !!}</td>
                            <td>{!! $contractannex->vacation !!}</td>
                            <td>{!! $contractannex->pers_care !!}</td>
                            <td>{!! $contractannex->child_study !!}</td>
                            <td>{!! $contractannex->fidelity !!}</td>
                            <td>{!! $contractannex->transport !!}</td>
                            <td>
                                <a href="{{ route('contractannex.show',[$contractannex->id]) }}" class="btn btn-sm btn-outline-secondary" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="{{ __('general.View') }}"><i class="bi bi-binoculars"></i></a>
                                <a href="{{ route('contractannex.edit',[$contractannex->id]) }}" class="btn btn-sm btn-outline-success" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="{{ __('general.Edit') }}"><i class="bi bi-pencil-square"></i></a>
                                <form method="POST" action="{{ route('contractannex.destroy',[$contractannex->id]) }}" style="display: inline;" onclick="return confirm('{{__('general.Delete_Confirm')}}');">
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
        window.route_mass_crud_entries_destroy = '{{ route('contractannex.mass_destroy') }}';
    </script>

@endsection