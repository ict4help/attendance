<div class="row p-2 text-center fs-4">
    {{ __('general.Chart') }}
</div><hr>

<div class="row">
	<div class="col-sm-12 col-md-3">
		<div class="card shadow mb-3 p-1" style="height: 37rem;">
			<div class="card-header bg-white text-dark">
				{{ __('general.Users') }}
			</div>
			<div class="card-body">                     
				<canvas id="myChartUser"></canvas>
			</div>
		</div>
	</div>	

	<div class="col-sm-12 col-md-6">
		<div class="card shadow mb-3 p-1" style="height: 37rem;">
			<div class="card-header bg-white text-dark">
				{{ __('general.Holidays') }}
			</div>
			<div class="card-body">                     
				<canvas id="myChartHoliday"></canvas>
			</div>
		</div>
	</div>

	<div class="col-sm-12 col-md-3">
		<div class="card shadow mb-3 p-1" style="height: 37rem;">
			<div class="card-header bg-white text-dark">
				{{ __('general.Leaves') }}
			</div>
			<div class="card-body">                     
				<canvas id="myChartLeave"></canvas>
			</div>
		</div>
	</div>
</div>