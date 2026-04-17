@extends('layouts.app')

@section('content')

<title>{{__('general.Allinside_MyProfile')}}</title>

<div class="container p-2 mt-2">
  <div class="row justify-content-center gap-3">
    <div class="card mb-4" style="width: 26rem;">
      <div class="card-header bg-white text-dark">{{__('general.Allinside_Profile_Information')}}</div>
        <div class="card-body">                     
          @include('profile.partials.update-profile-information-form')
        </div>
      </div>&nbsp;

    <div class="card mb-4" style="width: 26rem;">
      <div class="card-header bg-white text-dark">{{__('general.Allinside_Password_Information')}}</div>
        <div class="card-body">                     
          @include('profile.partials.update-password-form')
        </div>
      </div>&nbsp;

    <!-- <div class="card" style="width: 26rem;">
      <div class="card-header bg-white text-dark">{{__('general.Allinside_Account_Deletion_Information')}}</div>
        <div class="card-body">                     
          @include('profile.partials.delete-user-form')
        </div>
      </div>&nbsp;
    </div> -->
  </div>
</div>

@endsection