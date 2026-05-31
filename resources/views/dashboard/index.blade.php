@extends('layouts.app')

@section('content')

@section('title', __('general.Dashboard'))

<!-- <div class="row p-2 text-center fs-4">
    {{ __('general.Dashboard') }}
</div><hr> -->

@if (Auth::user()->roleid == 'Admin' OR Auth::user()->roleid == 'HR')

    <div class="row p-3 justify-content-center">
        
        <div class="col-md-6 d-flex flex-column">
            <div class="row p-2 text-center fs-4">
                {{ __('general.Calendar') }}
            </div><hr>
            <div class="shadow mb-4 flex-grow-1" id="calendar"></div>                               
        </div>

        <div class="col">
            <div class="col-md-12">
                @include('dashboard.chart_holidays')
            </div>

            <div class="col-md-12">            
                @include('dashboard.table_attendance')                
            </div>
        </div>

        <div class="col-12">
            @include('dashboard.chart_users_holiday_leave')                                
        </div>
        
    </div>

@elseif (Auth::user()->roleid == 'Manager')

    <div class="row p-3 justify-content-center">
        
        <div class="col-md-6 d-flex flex-column">
            <div class="row p-2 text-center fs-4">
                {{ __('general.Calendar') }}
            </div><hr>
            <div class="shadow mb-4 flex-grow-1" id="calendar"></div>                               
        </div>

        <div class="col">
            <div class="col-md-12">
                @include('dashboard.chart_holidays')
            </div>

            <div class="col-md-12">            
                @include('dashboard.table_attendance')                
            </div>
        </div>

        <div class="col-12">
            @include('dashboard.chart_users_holiday_leave')                                
        </div>
        
    </div>

@elseif (Auth::user()->roleid == 'User')    

    <div class="row justify-content-center">
        <div class="p-2 fs-4">
            {{ __('general.Leaves_This_Month') }}
        </div><hr>
        <div class="col-md-6 mb-4">
            <div class="shadow mb-4 flex-grow-1" id="calendar"></div>
        </div>
        <div class="col-md-6">
                @include('dashboard.table_attendance')
        </div>            
    </div>

@else
@endif

@endsection

@section('javascript')

<script type="text/javascript" >

    $('#exampleAttendance').DataTable({
        layout: {
            topStart: {
                buttons: ['copy', 'csv', 'excel', 'print', 'pageLength']
            }
        },
        pageLength: 5, // Set default number of records per page
        lengthMenu: [[10, 25, 50, -1], [10, 25, 50, "All"]], // Dropdown options
        scrollX: true,
        responsive: true,
        order: [[0, 'desc']] // Ensure this matches the intended column (0 is the first column, 'desc' for descending)
        //columnDefs: [{ width: '20%', targets: 0 }] //the width of an column (e.g. 0 is first one)

    });
</script>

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
                right: 'dayGridYear,dayGridMonth,timeGridWeek'
            },
            events: "{{ url('/calendar-events') }}",
        });

        calendar.render();
    });
</script>

@if (Auth::user()->roleid == 'Admin' OR Auth::user()->roleid == 'HR' OR Auth::user()->roleid == 'Manager')
<!-- Admin Charts -->
<!-- https://www.chartjs.org/docs/latest/getting-started/ -->
<script type="text/javascript">
const ctx = document.getElementById('myChartUser');
var usercount =  {{ Js::from($usercount) }};
var username =  {{ Js::from($username) }};

new Chart(ctx, {
    type: 'doughnut',
    data: {
        labels: username,
        datasets: [{
            label: '# Users ID',
            data: usercount,
            borderWidth: 1,
            backgroundColor: [
                '#FF6384', // Red
                '#36A2EB', // Blue
                '#FFCE56', // Yellow
                '#4BC0C0', // Teal
                '#9966FF', // Purple
                '#FF9F40', // Orange
                // Add more colors depending on number of bars
            ],
        }]
    },
    options: {
        /*scales: {
        y: {
        beginAtZero: true
        }
        }*/
        onClick: (e, elements) => {
            if (elements.length > 0) {
                const index = elements[0].index;
                const empCode = usercount[index]; // Assuming usercount[] = user CODEs
                const url = "{{ route('user.show', ':id') }}".replace(':id', empCode);
                window.location.href = url;
            }
        },
        plugins: {
            tooltip: {
                callbacks: {
                    label: (context) => `${context.label} (ID: ${usercount[context.dataIndex]})`
                }
            }
        }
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
            borderWidth: 1,
            backgroundColor: [
                '#FF6384', // Red
                '#36A2EB', // Blue
                '#FFCE56', // Yellow
                '#4BC0C0', // Teal
                '#9966FF', // Purple
                '#FF9F40', // Orange
                // Add more colors depending on number of bars
            ]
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
var userleaveid =  {{ Js::from($userleaveid) }};

new Chart(ctx2, {
    type: 'polarArea',
    data: {
        labels: userleavename,
        datasets: [{
            label: '# Leave',
            data: userleavecount,
            borderWidth: 1,
            backgroundColor: [
                '#FF6384', // Red
                '#36A2EB', // Blue
                '#FFCE56', // Yellow
                '#4BC0C0', // Teal
                '#9966FF', // Purple
                '#FF9F40', // Orange
                // Add more colors depending on number of bars
            ]
        }]
    },
    options: {
        /*scales: {
        y: {
        beginAtZero: true
        }
        }*/
        onClick: (e, elements) => {
            if (elements.length > 0) {
                const index = elements[0].index;
                const empCode = userleaveid[index]; // Assuming userleaveid[] = user CODEs
                const url = "{{ route('user.show', ':id') }}".replace(':id', empCode);
                window.location.href = url;
            }
        },
        plugins: {
            tooltip: {
                callbacks: {
                    label: (context) => `${context.label} (LeaveCount: ${userleavecount[context.dataIndex]})`
                }
            }
        }
    }
});
</script>

@else
@endif

@endsection