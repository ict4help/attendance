@extends('layouts.app')

@section('content')

<title>{{ __('general.Dashboard') }}</title>

@if (Auth::user()->roleid == 'Admin' OR Auth::user()->roleid == 'HR')

    <div class="container">
        <div class="row">
            <div class="col-12">
                <div id="calendar"></div>
                @include('dashboard.dashadminhr.chart_shadow_adminhr_users')                                
            </div>

            <div class="col-12">
                @include('dashboard.chart_shadow_all_attendance')
                @include('dashboard.dashadminhr.chart_table_adminhr_attendance')                
            </div>
        </div>
    </div>

@elseif (Auth::user()->roleid == 'Manager')

    <div class="container">
        <div class="row">
            <div class="col-12">
                <div id="calendar"></div><hr>
                    @include('dashboard.dashmanager.chart_shadow_manager_users')              
            </div>

            <div class="col-12">
                @include('dashboard.chart_shadow_all_attendance')
                @include('dashboard.dashmanager.chart_table_manager_attendance')                
            </div>
        </div>
    </div>

@elseif (Auth::user()->roleid == 'User')
    
    <div class="container">
        <div class="row">
            <div class="col-md-8">
                <div id="calendar"></div>
            </div>
            <div class="col-md-4">
                @include('dashboard.dashuser.chart_shadow_user_attendance')
            </div>            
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

<!-- <script src="https://www.chartjs.org/docs/latest/getting-started"></script> -->
<script type="text/javascript">
const ctx1 = document.getElementById('myChartUserLeave');
      var userleavedate =  {{ Js::from($userleavedate) }};
      var userleavecount =  {{ Js::from($userleavecount) }};

  new Chart(ctx1, {
    type: 'bar',
    data: {
      labels: userleavedate,
      datasets: [{
        label: "{{ __('general.Leave_Status_Approved') }}",
        data: userleavecount,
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