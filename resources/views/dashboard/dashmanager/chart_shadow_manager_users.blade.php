<div class="row">
  <div class="col-sm-12 col-md-3">
    <div class="card shadow mb-3 p-1" style="height: 27rem;">
      <div class="card-header bg-white">
        {{ __('general.Users') }}
      </div>
      <div class="card-body">                     
        <canvas id="myChartUser"></canvas>
      </div>
    </div>
  </div>

  <div class="col-sm-12 col-md-3">
    <div class="card shadow mb-3 p-1" style="height: 27rem;">
      <div class="card-header bg-white">
        {{ __('general.Leaves') }}
      </div>
      <div class="card-body">                     
        <canvas id="myChartLeave"></canvas>
      </div>
    </div>
  </div>

  <div class="col-sm-12 col-md-6">
    <div class="card shadow mb-3 p-1" style="height: 27rem;">
      <div class="card-header bg-white">
        {{ __('general.Holidays') }}
      </div>
      <div class="card-body">                     
        <canvas id="myChartHoliday"></canvas>
      </div>
    </div>
  </div>
</div>

@section('javascript')
<!-- https://www.chartjs.org/docs/latest/getting-started/ -->

<script type="text/javascript">
const ctx = document.getElementById('myChartUser');
      var usercount =  {{ Js::from($usercount) }};
      var username =  {{ Js::from($username) }};

  new Chart(ctx, {
    type: 'doughnut',
    data: {
      labels: usercount,
      datasets: [{
        label: '# Users ID',
        data: username,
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
@endsection