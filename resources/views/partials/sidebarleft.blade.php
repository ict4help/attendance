<div class="p-3">
    <img src="{{ route('uploadIcon.getIconDashboard', ['application_logo.png'])}}" style="width: 13rem; height: 100ph;"></img>
    <h5 class="mb-3 text-center">Menu</h5>
    <a href="{{ route('dashboard.index') }}" class="btn btn-outline-secondary text-start w-100 mb-2">
        <i class="bi bi-house px-2 fs-5"></i>{{ __('general.Dashboard') }}
    </a>

    @if(Auth::user()->roleid == 'Admin' OR Auth::user()->roleid == 'HR')
        <div class="dropdown mb-2">
            <button class="btn text-secondary text-start dropdown-toggle w-100" type="button" data-bs-toggle="dropdown">
                <i class="bi bi-people px-2 fs-5"></i>{{ __('general.Users') }}
            </button>
            <ul class="dropdown-menu w-100">
                <li><a class="dropdown-item text-center text-secondary" href="{{ route('user.index') }}">{{ __('general.View') }}</a></li>
                <li><hr class="dropdown-divider"></li>
                <li><a class="dropdown-item text-center text-secondary" href="{{ route('user.create') }}">{{ __('general.Create') }}</a></li>
            </ul>
        </div>

        <div class="dropdown mb-2">
            <button class="btn text-secondary text-start dropdown-toggle w-100" type="button" data-bs-toggle="dropdown">
                <i class="bi bi-building px-2 fs-5"></i>{{ __('general.Department') }}
            </button>
            <ul class="dropdown-menu w-100">
                <li><a class="dropdown-item text-center text-secondary" href="{{ route('department.index') }}">{{ __('general.View') }}</a></li>
                <li><hr class="dropdown-divider"></li>
                <li><a class="dropdown-item text-center text-secondary" href="{{ route('department.create') }}">{{ __('general.Create') }}</a></li>
            </ul>
        </div>
    @endif

    <a href="{{ route('holiday.index') }}" class="btn text-secondary text-start w-100 mb-2">
        <i class="bi bi-flag px-2 fs-5"></i>{{ __('general.Holidays') }}
    </a>

    @if(Auth::user()->roleid == 'Admin' OR Auth::user()->roleid == 'HR')
    <a class="btn text-secondary text-start"  href="{{ route('leavetype.index') }}" style="width: 12rem;" type="button">
      <i class="bi bi-briefcase start-0 px-2 fs-5"></i>{{ __('general.LeaveType') }}
    </a>
    <a class="btn text-secondary text-start"  href="{{ route('leave.leaveRequest') }}" style="width: 12rem;" type="button">
      <i class="bi bi-envelope start-0 px-2 fs-5"></i>{{ __('general.Leave_Request') }}
    </a>
    @elseif(Auth::user()->roleid == 'Manager')
    <a class="btn text-secondary text-start"  href="{{ route('leave.index') }}" style="width: 12rem;" type="button">
      <i class="bi bi-person-badge start-0 px-2 fs-5"></i>{{ __('general.Leave') }}
    </a> 
    <a class="btn text-secondary text-start"  href="{{ route('leave.leaveRequest') }}" style="width: 12rem;" type="button">
      <i class="bi bi-file-earmark-text start-0 px-2 fs-5"></i>{{ __('general.Leave_Request') }}
    </a> 
    @else
    <a class="btn text-secondary text-start"  href="{{ route('leave.index') }}" style="width: 12rem;" type="button">
      <i class="bi bi-person-badge start-0 px-2 fs-5"></i>{{ __('general.Leave') }}
    </a> 
    @endif
    
    <div class="dropdown mt-2">
      <a href="{{ route('attendance.index') }}"class="btn text-secondary text-start" style="width: 12rem;" type="button">
        <i class="bi bi-person-badge start-0 px-2 fs-5"></i>{{ __('general.Attendance') }}
      </a>
    </div>

    @if(Auth::user()->roleid == 'Admin' OR Auth::user()->roleid == 'HR')
    <div class="dropdown mt-2">
      <a href="{{ route('report.index') }}"class="btn text-secondary text-start" style="width: 12rem;" type="button">
        <i class="bi bi-file-earmark-ruled start-0 px-2 fs-5"></i>{{ __('general.Reports') }}
      </a>
    </div><hr>
    <div class="dropdown mt-2">
        <a href="{{ route('setting.index') }}" class="btn text-secondary text-start" style="width: 12rem;" type="button">
        <i class="bi bi-gear start-0 px-2 fs-5"></i>{{ __('general.Settings') }}</a>
    </div>
    @else
    @endif

    <div class="dropdown mt-2">
      <a href="{{ url('documentation') }}"class="btn text-secondary text-start" style="width: 12rem;" type="button">
        <i class="bi bi-file-earmark-text start-0 px-2 fs-5"></i>{{ __('general.Documentation') }}
      </a>
    </div>

    <hr>

    <p class="d-inline-flex mt-2">
      <button class="btn btn-outline-dark text-start" type="button" style="width: 12rem;" data-bs-toggle="collapse" data-bs-target="#collapseNavOffconvas" aria-expanded="false" aria-controls="collapseNavOffconvas">
        <i class="bi bi-info-square start-0 px-2 fs-5"></i>{{ __('general.Good_To_Know') }}
      </button>
    </p>
    <div class="collapse" id="collapseNavOffconvas">
      <div class="card card-body">
        @if(Auth::user()->roleid == 'Admin' OR Auth::user()->roleid == 'HR')
          {{ __('general.Good_To_Know_Text_Admin_HR') }}

        @elseif(Auth::user()->roleid == 'Manager')
          {{ __('general.Good_To_Know_Text_Manager') }}

        @else
          {{ __('general.Good_To_Know_Text_User') }}
          
        @endif
      </div>
    </div>

  </div>
</div>