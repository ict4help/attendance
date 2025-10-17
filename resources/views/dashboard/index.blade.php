@extends('layouts.app')

@section('content')

@section('title', __('general.Dashboard'))

@if (Auth::user()->roleid == 'Admin' OR Auth::user()->roleid == 'HR')

    <!-- <div class="shadow bg-body-tertiary rounded"> -->
        <div class="row p-3 justify-content-center">
            <div class="col-12">
                <div class="shadow" id="calendar"></div>
                @include('dashboard.dashadminhr.chart_shadow_adminhr_users')                                
            </div>

            <div class="col-12">
                @include('dashboard.chart_shadow_all_attendance')
                @include('dashboard.dashadminhr.chart_table_adminhr_attendance')                
            </div>
        </div>
    </div>

@elseif (Auth::user()->roleid == 'Manager')

    <!-- <div class="container"> -->
        <div class="row justify-content-center text-center">
            <div class="col-12">
                <div class="shadow" id="calendar"></div><hr>
                    @include('dashboard.dashmanager.chart_shadow_manager_users')              
            </div>

            <div class="col-12">
                @include('dashboard.chart_shadow_all_attendance')
                @include('dashboard.dashmanager.chart_table_manager_attendance')                
            </div>
        </div>
    <!-- </div> -->

@elseif (Auth::user()->roleid == 'User')    

    <div class="row justify-content-center text-center">
        <div class="col-6">
            <div class="shadow" id="calendar"></div>
        </div>
        <div class="col-6">
            @include('dashboard.dashuser.chart_shadow_user_attendance')
        </div>            
    </div>

@else
@endif

@endsection

@section('javascript')

<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.7/index.global.min.js"></script>
<!-- <script src="{{ url('public/quickadmin/calendar') }}/fullcalendar@_6.1.17_index.global.min.js"></script> -->

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const calendarEl = document.getElementById('calendar');

        if (!calendarEl) {
            console.warn('Calendar div not found!');
            return;
        }

        const calendar = new FullCalendar.Calendar(calendarEl, {
            initialView: 'dayGridMonth',
            themeSystem: 'bootstrap5',
            headerToolbar: {
                left: 'prev,next today',
                center: 'title',
                right: 'dayGridMonth,timeGridWeek,listWeek'
            },
            events: "{{ url('/calendar-events') }}",
        });

        calendar.render();
    });
</script>

<!-- Admin Charts -->
<!-- https://www.chartjs.org/docs/latest/getting-started/ -->
<script type="text/javascript">
const ctx = document.getElementById('myChartUser');
var userleavecountadmin =  {{ Js::from($userleavecountadmin) }};
var userleavename =  {{ Js::from($userleavename) }};

new Chart(ctx, {
type: 'doughnut',
data: {
labels: userleavecountadmin,
datasets: [{
label: '# Users ID',
data: userleavename,
borderWidth: 1
}]
},
options: {
/*scales: {
y: {
beginAtZero: true
}
}*/
}
});
</script>

<script type="text/javascript">
const ctx2 = document.getElementById('myChartLeave');
var userleavecount =  {{ Js::from($userleavecount) }};
var userleavename =  {{ Js::from($userleavename) }};

new Chart(ctx2, {
type: 'polarArea',
data: {
labels: userleavecount,
datasets: [{
label: '# Leave',
data: userleavename,
borderWidth: 1
}]
},
options: {
/*scales: {
y: {
beginAtZero: true
}
}*/
}
});
</script>

<script type="text/javascript">
const ctx1 = document.getElementById('myChartHoliday');
var holidayscountfreedaykey =  {{ Js::from($holidayscountfreedaykey) }};
var holidayscountfreedayvalue =  {{ Js::from($holidayscountfreedayvalue) }};

new Chart(ctx1, {
type: 'bar',
data: {
labels: holidayscountfreedaykey,
datasets: [{
label: '# Holiday',
data: holidayscountfreedayvalue,
borderWidth: 1
}]
},
options: {
/*scales: {
y: {
beginAtZero: true
}
}*/
}
});
</script>

<!-- User Charts -->
<!-- <script src="https://www.chartjs.org/docs/latest/getting-started"></script> -->
<script type="text/javascript">
const ctx1 = document.getElementById('myChartUserLeave');
      var userleavedate =  {{ Js::from($userleavedate) }};
      var userleavecountuser =  {{ Js::from($userleavecountuser) }};

  new Chart(ctx1, {
    type: 'bar',
    data: {
      labels: userleavedate,
      datasets: [{
        label: "{{ __('general.Leave_Status_Approved') }}",
        data: userleavecountuser,
        borderWidth: 1
      }]
    },
    options: {
      /*scales: {
        y: {
          beginAtZero: true
        }
      }*/
    }
  });
</script>
@endsection