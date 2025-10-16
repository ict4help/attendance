@extends('layouts.app')

@section('content')

<title>{{ __('general.Documentation') }}</title>
<?php use Auth as Auth; ?>

<div class="row">
  <div class="col-4">
    <div id="list-documentation" class="list-group fixed">
      @if(Auth::user()->roleid == 'Admin' OR Auth::user()->roleid == 'HR')
      <a class="list-group-item list-group-item-action" href="#list-item-0">Introduction</a>
      @else
      @endif
      <a class="list-group-item list-group-item-action" href="#list-item-1">Dashboard</a>
      <a class="list-group-item list-group-item-action" href="#list-item-2">User</a>
      <a class="list-group-item list-group-item-action" href="#list-item-3">Department</a>
      <a class="list-group-item list-group-item-action" href="#list-item-4">Holiday</a>
      <a class="list-group-item list-group-item-action" href="#list-item-5">Leave</a>
      <a class="list-group-item list-group-item-action" href="#list-item-6">Leave Type</a>
      <a class="list-group-item list-group-item-action" href="#list-item-7">Request</a>
      <a class="list-group-item list-group-item-action" href="#list-item-8">Attendance</a>
      <a class="list-group-item list-group-item-action" href="#list-item-9">Report</a>
      <a class="list-group-item list-group-item-action" href="#list-item-10">Setting</a>
    </div>
  </div>
  <div class="col-8">
    <div data-bs-spy="scroll" data-bs-target="#list-documentation" data-bs-smooth-scroll="true" class="scrollspy-example scrollit" tabindex="0">
      @if(Auth::user()->roleid == 'Admin' OR Auth::user()->roleid == 'HR')
      <h4 id="list-item-0">Introduction</h4>
      <p>There are 4 User Roles - HR, Manager and User but only 3 are used (Admin Role is for development purpose). Each Role except HR has limited access to the Menu and other application features. These Roles are given under the User Menu by an HR member. So, the HR Role has full access to the application. The Admin Role shouldn’t be used at all. Is designed for development support and issues problems and can’t be deleted. The password account can be changed under your Profile Menu. The Manager has the ability to approve his/her own department user's Holiday Requests Menu. Each User will have a limitation of the Menu features.</p>
      @else
      @endif
      <h4 id="list-item-4">Dashboard</h4>
      <p>The Dashboard is designed to have an overview of some activities.</p>
      <h4 id="list-item-5">User</h4>
      <p>Access to User settings and preferences.</p>
      <h4 id="list-item-6">Department</h4>
      <p>Access to Department settings and preferences.</p>
      <h4 id="list-item-7">Holiday</h4>
      <p>The HR members with the HR Role account can fill the non-working days.</p>
      <h4 id="list-item-8">Leave</h4>
      <p>The Leave Menu allows Users to create and manage their leave.</p>
      <h4 id="list-item-9">Leave Type</h4>
      <p>On the Leave Type the HR members with the HR Role account can create the options for Leave such "Holiday, Trip, Medical".</p>
      <h4 id="list-item-10">Request</h4>
      <p>On the Request menu the Manager members with Manager Role approve the Users (members of their department) request.</p>
      <h4 id="list-item-11">Attendance</h4>
      <p>On the Attendance menu the Users can follow their leave requests approval status. If they're in the table list then their Leave is approved. The list shows only the current month, but using the Filter can be seen the other month too.</p>
      <h4 id="list-item-12">Report</h4>
      <p>The Report Menu contains the User Attendance and the options to export data in various formats (e.g., CSV, PDF).</p>
      <h4 id="list-item-13">Setting</h4>
      <p>Here are the key features of the app settings.</p>
    </div>
  </div>
</div>

<style type="text/css">
.fixed {
        position: fixed;
        width: 30%;
}
.scrollit {
        float: left;
        width: 75%
}
</style>

@stop