@extends('layouts.app')

@section('title', __('general.Leave'))

@php
	use Auth as Auth;
@endphp

@section('content')

<div class="row">
	<div class="col-2">
		<div id="list-documentation" class="list-group">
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
	<div class="col-10">
		<div data-bs-spy="scroll" data-bs-target="#list-documentation" data-bs-smooth-scroll="true" class="scrollspy-example scrollit" tabindex="0">
			@if(Auth::user()->roleid == 'Admin' OR Auth::user()->roleid == 'HR')
			<h4 id="list-item-0">Introduction</h4>
			<p>Attendance Management System (AMS) is a sophisticated solution designed to streamline and automate the process of tracking attendance for employees, or members of an organization. Mobile user friendly too. Build on Laravel 11 Framework, PHP 8.2.0 and MySQL 8.0.21. Credentials: admin@admin.com/admin123456 & hr@admin.com/hr123456 &  manager@admin.com/manager123456 & user@admin.com/user123456 (Passwords must be changed after installation). HelpDesk: https://helpdesk.allinsidemarket.eu</p>
			<h4 id="list-item-0">Roles</h4>
			<p>There are 4 Roles - Admin, HR, Manager and User but only 3 are used (Admin Role is for development purpose). Each Role except HR has limited access to the Menu and other application features. These Roles are given under the User Menu by an HR member. So, the HR Role has full access to the application. The Admin account shouldn’t be used at all. Is designed for development support and issues problems and can’t be edited or deleted, but we advice to change their passwords for security reason using their Profile Menu. Also HR, Manager & User accounts can't be deleted since are default accounts. The password can be changed under your Profile Menu. The Manager has the ability to approve his/her own user's department  Holiday Requests.</p>
			@else
			@endif
			<h4 id="list-item-4">Dashboard</h4>
			<p>The Dashboard is designed to have an overview of some activities such Holidays, Requests, Users...</p>
			<h4 id="list-item-5">User</h4>
			<p>Access to User settings and preferences. Change user role, password...</p>
			<h4 id="list-item-6">Department</h4>
			<p>Access to Department settings and preferences. Update department name.</p>
			<h4 id="list-item-7">Holiday</h4>
			<p>The HR members with the HR Role account can fill the non-working days of the current month.</p>
			<h4 id="list-item-8">Leave</h4>
			<p>The Leave Menu allows Users to create and manage their leave, then the Manager of their department will Approve or Deny the request.</p>
			<h4 id="list-item-9">Leave Type</h4>
			<p>On the Leave Type the HR members with the HR Role account can fill up the options for Leave such "Holiday, Trip, Medical".</p>
			<h4 id="list-item-10">Request</h4>
			<p>On the Request menu the Manager members with Manager Role can approve the Users (members of their department) request.</p>
			<h4 id="list-item-11">Attendance</h4>
			<p>On the Attendance menu the Users can follow their leave requests approval status. If they're in the table list then their Leave request is approved. The list shows only the current month, but using the Filter can be seen other months.</p>
			<h4 id="list-item-12">Report</h4>
			<p>The Report can be created by exporting data in various formats (e.g., CSV, PDF) clicking on the spcific buttons (CSV, Excel, Print) founded on the Attendance, Leave Menu Pages.</p>
			<h4 id="list-item-13">Setting</h4>
			<p>Here are the key features of the app settings. Change site name, favicon, logo. Put the site under Maintenance Mode. Run some Artisan Commands.</p>
		</div>
	</div>
</div>

<style type="text/css">
.scrollit {
		float: left;
		width: 75%
	}
</style>

@stop