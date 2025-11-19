<!-- <img height="250" id="svg_2" width="250" x="10" y="10" src="myfiles/icons/application_logo.png" class="mx-auto d-block" alt="...">
<img src="{{ route('uploadIcon.getIconDashboard', ['application_logo.png'])}}" style="width: 180px; height: 50px;"></img> -->

<?php
use App\Models\Setting as Setting;
?>
<?php
	if(Schema::hasTable('settings')){
		$imgheight = Setting::orderBy('id', 'asc')->value('imgheight');
		$imgwidth = Setting::orderBy('id', 'asc')->value('imgwidth');
	}else{}
?>
@if(Schema::hasTable('settings'))
<img height="{{$imgheight}}" width="{{$imgwidth}}" src="{{ route('uploadIcon.getIconDashboard', ['application_logo.png'])}}" class="mx-auto d-block" alt="Attendance">
@endif