@extends('layouts.app')

@section('title', __('Company'))

@section('content')

@if(Auth::user()->roleid == 'Admin' OR Auth::user()->roleid == 'HR')

<div class="card shadow">
    <div class="card-header" style="background: #3F4E5E;">
        <div class="d-flex align-items-center gap-2 w-100">
            <a href="{{ route('company.create') }}" class="btn btn-sm btn-outline-warning input-group-text">{{ __('general.Create') }}</a>
            <label class="form-control bg-transparent text-light text-center">{{ __('general.Company') }}</label>
            <a href="{{ route('company.create') }}" class="btn btn-sm btn-outline-warning input-group-text">{{ __('general.Create') }}</a>
        </div>
    </div>

    <div class="justify-content-center p-3">
        <table id="exampleCompany" class="table table-striped table-bordered table-hover table-condensed table-responsive text-start {{ count($companies) > 0 ? 'datatable' : '' }} dt-select" style="width: 100%; font-size: 14px;">
            <thead>
                <tr class="text-bg-secondary">
                    <th>{{ __('ID') }}</th>
                    <th>{{ __('general.Company') }}</th>
                    <th>{{ __('general.VAT') }}</th>
                    <th>{{ __('general.CUI') }}</th>
                    <th>{{ __('general.CIF') }}</th>
                    <th>{{ __('general.Phone_Number') }}</th>
                    <th>{{ __('general.Country') }}</th>
                    <th>{{ __('general.City') }}</th>
                    <th>{{ __('general.ZIP') }}</th>
                    <th>{{ __('general.Email') }}</th>
                    <th>{{ __('general.County/Area') }}</th>
                    <th>{{ __('general.Address') }}</th>                                       
                    <th>{{ __('general.Currency') }}</th>
                    <th>{{ __('general.Status') }}</th>
                    <th>{{ __('general.CAS') }}</th>
                    <th>{{ __('general.CASS') }}</th>
                    <th>{{ __('general.TAX') }}</th>
                    <th>{{ __('general.Meal_Ticket') }}</th>
                    <th>{{ __('general.Bank_Name') }}</th>
                    <th>{{ __('general.Bank_Account') }}</th> 
                    <th>{{ __('general.Website') }}</th>                   
                    <th>{{ __('general.Created_By') }}</th>
                    <th>{{ __('general.Updated_By') }}</th>
                    <th>{{__('general.Options') }}</th>
                </tr>
            </thead>
            
            <tbody>
                @if (count($companies) > 0)
                    @foreach ($companies as $company)
                    
                        <tr data-entry-id="{{ $company->id }}">
                            <td>{{ $company->id }}</td>
                            <td>{{ $company->name }}</td>
                            <td>{{ $company->vatnr }}</td>
                            <td>{{ $company->cuinr }}</td>
                            <td>{{ $company->cifnr }}</td>
                            <td>{{ $company->phonenumber }}</td>
                            <td>{{ $company->country_id }}</td>
                            <td>{{ $company->city }}</td>
                            <td>{{ $company->zip }}</td>
                            <td>{{ $company->email }}</td>
                            <td>{{ $company->county }}</td>
                            <td>{{ $company->address }}</td>                                                       
                            <td>{!! $company->currencyName['currencyname'] ?? ''!!}</td>
                            <td>{{ $company->status }}</td>
                            <td>{{ $company->cas }}</td>
                            <td>{{ $company->cass }}</td>
                            <td>{{ $company->tax }}</td>
                            <td>{{ $company->meal_ticket }}</td>
                            <td>{{ $company->bank_name }}</td>
                            <td>{{ $company->bank_account }}</td> 
                            <td>{{ $company->website }}</td>                         
                            <td>{!! $company->companyUserName['name'] ?? ''!!}</td>
                            <td>{!! $company->companyUpdatedUserName['name'] ?? ''!!}</td>
                            <td>
                                <div class="input-group">
                                    <a href="{{ route('company.show',[$company->id]) }}" class="btn btn-sm btn-outline-secondary" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="{{__('general.View')}}"><i class="bi bi-binoculars"></i></a>
                                    <a href="{{ route('company.edit',[$company->id]) }}" class="btn btn-sm btn-outline-success ms-1" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="{{ __('general.Edit') }}"><i class="bi bi-pencil-square"></i></a>
                                    <form method="POST" action="{{ route('company.destroy',[$company->id]) }}" style="display: inline;" onclick="return confirm('{{__('general.Delete_Confirm')}}');">
                                    @csrf
                                    @method ('DELETE')
                                        <button class="btn btn-sm btn-outline-danger ms-1" type="submit" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="{{ __('general.Delete') }}"><i class="bi bi-trash3-fill"></i></button>
                                    </form>
                                </div>
                            </td>
                        </tr>                                            
                    @endforeach
                @else
                @endif
            </tbody>
        </table>
    </div>
</div>
@else
    <div class="shadow p-2 mt-2 bg-body-secondary text-center rounded">
    {{ __('Forbiden access') }}
    </div>
@endif
@stop

@section('javascript')

<script type="text/javascript" >

    $('#exampleCompany').DataTable({
    layout: {
      topStart: {
          buttons: ['copy', 'csv', 'excel', 'print']
      }
    },
    scrollX: true,
    responsive: true,
    order: [[0, 'desc']] // Ensure this matches the intended column (0 is the first column, 'desc' for descending)
    //columnDefs: [{ width: '10%', targets: 0 }] //the width of an column (e.g. 0 is first one)

});
</script>

@stop