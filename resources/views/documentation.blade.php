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
			<a class="list-group-item list-group-item-action" href="#list-item-11">Installation</a>
			<a class="list-group-item list-group-item-action" href="#list-item-12">Purchase Code</a>
			<a class="list-group-item list-group-item-action" href="#list-item-13">License</a>
        	<a class="list-group-item list-group-item-action" href="#list-item-14">Server Requirements</a>        	
        	<a class="list-group-item list-group-item-action" href="#list-item-15">Site & DB & Email Configuration</a>
        	<a class="list-group-item list-group-item-action" href="#list-item-16">Developer Guide</a>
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
			<h4 id="list-item-1">Dashboard</h4>
			<p>The Dashboard is designed to have an overview of some activities such Holidays, Requests, Users...</p>
			<h4 id="list-item-2">User</h4>
			<p>Access to User settings and preferences. Change user role, password...</p>
			<h4 id="list-item-3">Department</h4>
			<p>Access to Department settings and preferences. Update department name.</p>
			<h4 id="list-item-4">Holiday</h4>
			<p>The HR members with the HR Role account can fill the non-working days of the current month.</p>
			<h4 id="list-item-5">Leave</h4>
			<p>The Leave Menu allows Users to create and manage their leave, then the Manager of their department will Approve or Deny the request.</p>
			<h4 id="list-item-6">Leave Type</h4>
			<p>On the Leave Type the HR members with the HR Role account can fill up the options for Leave such "Holiday, Trip, Medical".</p>
			<h4 id="list-item-7">Request</h4>
			<p>On the Request menu the Manager members with Manager Role can approve the Users (members of their department) request.</p>
			<h4 id="list-item-8">Attendance</h4>
			<p>On the Attendance menu the Users can follow their leave requests approval status. If they're in the table list then their Leave request is approved. The list shows only the current month, but using the Filter can be seen other months.</p>
			<h4 id="list-item-9">Report</h4>
			<p>The Report can be created by exporting data in various formats (e.g., CSV, PDF) clicking on the spcific buttons (CSV, Excel, Print) founded on the Attendance, Leave Menu Pages.</p>
			<h4 id="list-item-10">Setting</h4>
			<p>Here are the key features of the app settings. Change site name, favicon, logo. Put the site under Maintenance Mode. Run some Artisan Commands.</p>
			<h4 id="list-item-11">Installation</h4>
			<ul>
				<li>Upload the pms_market.zip and unzip it on your server, then download the composer and install it <a href="https://getcomposer.org/download/" target="_blank" rel="noreferrer">Composer Download</a></li>
				<li>Download the DB (WAMP, LAMP, XAMP) on your server and follow the installation process provided by the DB vendor.</li>
				<li>Import the file (pms_market.sql) into DB using the credentials written on .env file (see DB & Email Configuration).</li>
				<li>Type in the browser your domain name "http://example.com/public" then log in with the provided credentials and you will reach the Dashboard page.</li>
				For any help, please do not hesitate to contact us <a href="https://helpdesk.allinsidemarket.eu" target="_blank">HelpDesk</a>
	        </ul>
	        <h4 id="list-item-12">Purchase Code</h4>
			<ul>
				Fill up the code (license code) under Settings Menu
			</ul>
			<ul>
				<input type="text" class="form-control" value="XXXXXXXXXXXXXXXXXXXXX" disabled> The license code will be provided by Us or other Vendors after purchase. For any help, please do not hesitate to contact us <a href="https://helpdesk.allinsidemarket.eu" target="_blank">HelpDesk</a>
			</ul>
			<h4 id="list-item-13">License</h4>
			<ul>There are two types of licenses available:
				<li><strong>Regular License:</strong></li>
				<li>For software Updates used in a single end product where end user is charged for an yearly renewal.</li>
				<li><strong>Support License:</strong></li>
				<li>For Updates & Support used in a single end product where end user is charged for an yearly renewal.</li>
				<strong>
					<div class="warning custom-block">
						<p class="custom-block-title">Warning</p>
					</div>
				</strong>
				One license is valid for one client or end user (personal or company). If you intend to use it for multiple clients or end users (personal or company), you must purchase additional licenses. For any help, please do not hesitate to contact us <a href="https://helpdesk.allinsidemarket.eu" target="_blank">HelpDesk</a></li>
			</ul>
	        <h4 id="list-item-14">Server Requirements</h4>
			<ul>PHP >= 8.2.0<br>
				cURL PHP Extension<br>
				OpenSSL PHP Extension<br>
				ZIP PHP Extension<br>
				PDO PHP Extension<br>
				XML PHP Extension<br>
				JSON PHP Extension<br>
				DOM PHP Extension<br>
				Mbstring PHP Extension<br>
			</ul>
			<h4 id="list-item-15">Site & DB & Email Configuration</h4>
			<ul>Update the .env file with the App name, Timezone data
				<div class="card bg-tertiar p-2 text-dark">
				APP_NAME=PMS (change with any name)<br>
				APP_ENV=local (leave like this "locale")<br>
				APP_KEY=base64:2CC5R8QbDUtVr3X1TVDg9Js4fxsRhN8IHWkt/Kxe9L8= (change it in Settings-Commands-KeyGenerate)<br>
				APP_DEBUG=true (change to "true" or "false" to see the errors in browser)<br>
				APP_TIMEZONE=UTC (change to your location timezone e.g. Europe/London )<br>
				APP_URL=http://localhost (leave like this "localhost")<br>
				</div>For any help, please do not hesitate to contact us <a href="https:/helpdesk.allinsidemarket.eu" target="_blank">HelpDesk</a>
			</ul>
			<ul>Update the .env file with the server DB data
				<div class="card bg-tertiar p-2 text-dark">
				DB_CONNECTION=mysql<br>
				DB_HOST=127.0.0.1<br>
				DB_PORT=3306<br>
				DB_DATABASE=<br>
				DB_USERNAME=<br>
				</div>For any help, please do not hesitate to contact us <a href="https:/helpdesk.allinsidemarket.eu" target="_blank">HelpDesk</a>
			</ul>
			<ul>Update the .env file with the email data
				<div class="card bg-tertiar p-2 text-dark">
				MAIL_MAILER=log<br>
				MAIL_HOST=127.0.0.1<br>
				MAIL_PORT=2525<br>
				MAIL_USERNAME=<br>
				MAIL_PASSWORD=<br>
				MAIL_ENCRYPTION=yes/null (type "yes" or "null")<br> 
				MAIL_FROM_ADDRESS="hello@example.com" (change to your email address server)<br>
				MAIL_FROM_NAME="${APP_NAME}"<br>
				</div>For any help, please do not hesitate to contact us <a href="https:/helpdesk.allinsidemarket.eu" target="_blank">HelpDesk</a>
			</ul>
			<h4 id="list-item-16">Site & DB & Email Configuration</h4>
			<ul>We provide a guide to execute some artisan command under application user interface.
				<div class="card bg-tertiar p-2 text-dark">
				Cache Clear | Config Clear | Composer Dump-Autoload | Route Clear
				</div>For any help, please do not hesitate to contact us <a href="https:/helpdesk.allinsidemarket.eu" target="_blank">HelpDesk</a>
			</ul>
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