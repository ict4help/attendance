<div class="mt-3">

	<x-application-logo/>
	<hr>

	<!-- <h5 class="mb-3 text-center">{{ __('general.Menu') }}</h5> -->
	<a href="{{ route('dashboard.index') }}" class="btn btn-secondary text-start w-100 mb-2">
		<i class="bi bi-house px-2 fs-5"></i>{{ __('general.Dashboard') }}
	</a>

	<a href="{{ route('leave.index') }}" class="btn text-light text-start" type="button">
		<i class="bi bi-person-badge start-0 px-2 fs-4"></i>{{ __('general.Leave') }}
	</a>

	<a class="btn text-light text-start"  href="{{ route('leavetype.index') }}" type="button">
		<i class="bi bi-briefcase start-0 px-2 fs-5"></i>{{ __('general.LeaveType') }}
	</a>

	<a href="{{ route('holiday.index') }}" class="btn text-light text-start">
		<i class="bi bi-flag px-2 fs-5"></i>{{ __('general.Holidays') }}
	</a>

	<a href="{{ route('attendance-main.index') }}" class="btn text-light text-start" type="button">
		<i class="bi bi-person-badge start-0 px-2 fs-4"></i>{{ __('general.Attendance') }}
	</a>

	<hr>

	@if(Auth::user()->roleid == 'Admin' OR Auth::user()->roleid == 'HR')

		<a href="{{ route('overtime.index') }}" class="btn text-light text-start">
			<i class="bi bi-flag px-2 fs-5"></i>{{ __('general.Overtime') }}
		</a>

		<a href="{{ route('overtimetype.index') }}" class="btn text-light text-start">
			<i class="bi bi-flag px-2 fs-5"></i>{{ __('general.OvertimeType') }}
		</a>

		<a href="{{ route('vacation.index') }}" class="btn text-light text-start">
			<i class="bi bi-flag px-2 fs-5"></i>{{ __('general.Vacation') }}
		</a>

		<hr>

		<div class="dropdown mb-2">
			<button class="btn text-light text-start dropdown-toggle w-100" type="button" data-bs-toggle="dropdown">
				<i class="bi bi-people px-2 fs-5"></i>{{ __('general.Users') }}
			</button>
			<ul class="dropdown-menu w-100">
				<li><a class="dropdown-item text-center text-secondary" href="{{ route('user.index') }}">{{ __('general.View') }}</a></li>
				<li><hr class="dropdown-divider"></li>
				<li><a class="dropdown-item text-center text-secondary" href="{{ route('user.create') }}">{{ __('general.Create') }}</a></li>
			</ul>
		</div>

		<div class="dropdown mb-2">
			<button class="btn text-light text-start dropdown-toggle w-100" type="button" data-bs-toggle="dropdown">
				<i class="bi bi-building px-2 fs-5"></i>{{ __('general.Departments') }}
			</button>
			<ul class="dropdown-menu w-100">
				<li><a class="dropdown-item text-center text-secondary" href="{{ route('department.index') }}">{{ __('general.View') }}</a></li>
				<li><hr class="dropdown-divider"></li>
				<li><a class="dropdown-item text-center text-secondary" href="{{ route('department.create') }}">{{ __('general.Create') }}</a></li>
			</ul>
		</div>		

		<hr>

		<div class="mt-2">
			<a href="{{ route('setting.index') }}" class="btn text-light text-start" type="button">
				<i class="bi bi-gear start-0 px-2 fs-5"></i>{{ __('general.Settings') }}
			</a>
		</div>

		<div class="mt-2">
			<a href="{{ route('useraction.index') }}" class="btn text-light text-start" type="button">
				<i class="bi bi-gear start-0 px-2 fs-5"></i>{{ __('general.UserAction') }}
			</a>
		</div>

		<div class="mt-2">
			<a href="{{ route('company.index') }}" class="btn text-light text-start" type="button">
				<i class="bi bi-gear start-0 px-2 fs-5"></i>{{ __('general.Company') }}
			</a>
		</div>

		<div class="mt-2">
			<a href="{{ route('currency.index') }}" class="btn text-light text-start" type="button">
				<i class="bi bi-gear start-0 px-2 fs-5"></i>{{ __('general.Currency') }}
			</a>
		</div>

		<div class="mt-2">
			<a href="{{ route('country.index') }}" class="btn text-light text-start" type="button">
				<i class="bi bi-gear start-0 px-2 fs-5"></i>{{ __('general.Country') }}
			</a>
		</div>

		<hr>

		<a href="{{ route('contract.index') }}" class="btn text-light text-start" type="button">
			<i class="bi bi-person-badge start-0 px-2 fs-4"></i>{{ __('general.Contract') }}
		</a>
		<a href="{{ route('contractannex.index') }}" class="btn text-light text-start" type="button">
			<i class="bi bi-person-badge start-0 px-2 fs-4"></i>{{ __('general.Contract_Annex') }}
		</a>

		<hr>

		<a href="{{ route('expense.index') }}" class="btn text-light text-start" type="button">
			<i class="bi bi-person-badge start-0 px-2 fs-4"></i>{{ __('general.Expense') }}
		</a>

		<a href="{{ route('expensetype.index') }}" class="btn text-light text-start" type="button">
			<i class="bi bi-person-badge start-0 px-2 fs-4"></i>{{ __('general.ExpenseType') }}
		</a>

		<hr>

		<a href="{{ route('benefit.index') }}" class="btn text-light text-start" type="button">
			<i class="bi bi-person-badge start-0 px-2 fs-4"></i>{{ __('general.Benefit') }}
		</a>

		<hr>

		<a href="{{ route('deduction.index') }}" class="btn text-light text-start" type="button">
			<i class="bi bi-person-badge start-0 px-2 fs-4"></i>{{ __('general.Deduction') }}
		</a>

		<a href="{{ route('deductionpersoncare.index') }}" class="btn text-light text-start" type="button">
			<i class="bi bi-person-badge start-0 px-2 fs-4"></i>{{ __('general.DeductionPersonCare') }}
		</a>

		<hr>

		<a href="{{ route('payroll.index') }}" class="btn text-light text-start" type="button">
			<i class="bi bi-person-badge start-0 px-2 fs-4"></i>{{ __('general.Payroll') }}
		</a>

		<a href="{{ route('payrollsetting.index') }}" class="btn text-light text-start" type="button">
			<i class="bi bi-person-badge start-0 px-2 fs-4"></i>{{ __('general.PayrollSetting') }}
		</a>

		<form method="POST" action="{{ route('payroll.generate') }}">
		@csrf
			<input type="hidden" name="year" value="{{ now()->year }}">
			<input type="hidden" name="month" value="{{ now()->month }}">

			<button type="submit" class="btn text-light text-start" type="button">
				<i class="bi bi-person-badge start-0 px-2 fs-4"></i>{{ __('general.Generate') }}
			</button>
		</form>

		<a href="{{ route('hr.dashboard') }}" class="btn text-light text-start" type="button">
			<i class="bi bi-person-badge start-0 px-2 fs-4"></i>{{ __('general.Overview') }}
		</a>

		<hr>

	@elseif(Auth::user()->roleid == 'Manager')        
		<a class="btn text-light text-start"  href="{{ route('leave.leaveRequest') }}" type="button">
			<i class="bi bi-envelope start-0 px-2 fs-5"></i>{{ __('general.Leave_Request') }}
		@if($leavePending > 0)
			<div class="badge bg-white text-dark ms-2"><b>{{ $leavePending }}</b></div>
		@else
		@endif
		</a>
	@else 
	@endif

	<a href="{{ url('documentation') }}"class="btn text-light text-start" type="button">
		<i class="bi bi-file-earmark-text start-0 px-2 fs-5"></i>{{ __('general.Documentation') }}
	</a>

	<hr>

	<div class="d-inline-flex ms-3 mt-2">
		<button class="btn btn-dark text-start" type="button" data-bs-toggle="collapse" data-bs-target="#collapseNavOffconvas" aria-expanded="false" aria-controls="collapseNavOffconvas">
			<i class="bi bi-info-square start-0 px-2 fs-5"></i>{{ __('general.Good_To_Know') }}
		</button>
	</div><hr>
	<div class="collapse" id="collapseNavOffconvas">
		<div class="card card-body">
			@if(Auth::user()->roleid == 'Admin')
				{{ __('general.Good_To_Know_Text_Admin') }}
			@elseif(Auth::user()->roleid == 'Manager')
				{{ __('general.Good_To_Know_Text_Manager') }}
			@else
				{{ __('general.Good_To_Know_Text_User') }}
			@endif
		</div>
	</div>
</div>