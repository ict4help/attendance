<!-- <form action="{{route('language.switch')}}" method="POST" class="inline">
	@csrf
	<select name="language" onchange="this.form.submit()" class="rounded bg-light text-gray-800 h-25" style="width: 7rem;">
		<option value="en" {{ app()->getlocale() === 'en' ? 'selected' : "" }}>English</option>
		<option value="ro" {{ app()->getlocale() === 'ro' ? 'selected' : "" }}>Romanian</option>
	</select>	
</form> -->

<!-- <form action="{{route('language.switch')}}" method="POST" class="inline">
	@csrf
	  <input class="form-check-input" type="radio" name="language" id="flexRadioDefault1" onchange="this.form.submit()" value="en" {{ app()->getlocale() === 'en' ? 'checked' : "" }}>
	  <label class="form-check-label" for="flexRadioDefault1">
	    <img src="{{route('uploadIcon.getIconDashboard', ['en_flag.png'])}}" class="px-2"></img>
	  </label>

	  <input class="form-check-input" type="radio" name="language" id="flexRadioDefault2" onchange="this.form.submit()" value="ro" {{ app()->getlocale() === 'ro' ? 'checked' : "" }}>
	  <label class="form-check-label" for="flexRadioDefault2">
	    <img src="{{route('uploadIcon.getIconDashboard', ['ro_flag.png'])}}" class="px-2"></img>
	  </label>
	</select>	
</form> -->

<form action="{{ route('language.switch') }}" method="POST"  class="inline">
    @csrf
    <button type="submit" name="language" value="en" class="btn" title="English">
        <span class="fi fi-us fis"></span>
    </button>
    <button type="submit" name="language" value="ro" class="btn" title="Romanian">
        <span class="fi fi-ro fis"></span>
    </button>
</form>