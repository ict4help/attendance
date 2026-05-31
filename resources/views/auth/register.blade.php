@extends('layouts.app')

@section('content')

	<div class="container text-dark">
		<div class="row mt-4">
		    <div class="row justify-content-center mt-4">
		        <div class="col-md-4">
		            <div class="card">
		                <div class="card-header text-white" style="background: #3F4E5E;">
		                    {{ __('general.Register') }}
		                </div>

		                <form method="POST" action="{{ route('register') }}">
		                    @csrf
		                    
		                <div class="card-body">
		                    <div class="row mb-3">
		                        <label for="name" class="col-md-4 col-form-label text-md-end">{{ __('general.Name') }}</label>

		                        <div class="col-md-8">
		                            <input id="name" type="text" minlength="3" maxlength="45" class="form-control @error('name') is-invalid @enderror" name="name" value="{{ old('name') }}" required autocomplete="name" autofocus pattern="^[a-zA-Z\s]+$" oninput="this.value = this.value.replace(/[^a-zA-Z\s]/g, '')" placeholder="{{ __('general.Only_Letters_Allowed') }}">

		                            @error('name')
		                                <span class="invalid-feedback" role="alert">
		                                    <strong>{{ $message }}</strong>
		                                </span>
		                            @enderror
		                        </div>
		                    </div>

		                    <div class="row mb-3">
		                        <label for="userCode" class="col-md-4 col-form-label text-md-end">{{ __('general.User_Code') }}</label>

		                        <div class="col-md-8">
		                            <input id="userCode" minlength="3" maxlength="10" type="text" class="form-control @error('usercode') is-invalid @enderror" name="usercode" value="{{ old('usercode') }}" autocomplete="usercode" placeholder="{{ __('general.One_Lower_Word_Only') }}" required>

		                            @error('name')
		                                <span class="invalid-feedback" role="alert">
		                                    <strong>{{ $message }}</strong>
		                                </span>
		                            @enderror
		                        </div>
		                    </div>

		                    <div class="row mb-3">
		                        <label for="email" class="col-md-4 col-form-label text-md-end">{{ __('general.Email_Address') }}</label>

		                        <div class="col-md-8">
		                            <input id="email" minlength="3" maxlength="45" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" oninput="this.value = this.value.toLowerCase().replace(/\s/g, '')" required autocomplete="email" placeholder="{{ __('general.No_Space') }}">

		                            @error('email')
		                                <span class="invalid-feedback" role="alert">
		                                    <strong>{{ $message }}</strong>
		                                </span>
		                            @enderror
		                        </div>
		                    </div>

		                    <div class="row mb-3">
		                        <label for="password" class="col-md-4 col-form-label text-md-end">{{ __('general.Password') }}</label>

		                        <div class="col-md-8">
		                            <input id="password" type="password" minlength="6" maxlength="20" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="new-password" placeholder="{{ __('general.No_Space') }}">

		                            @error('password')
		                                <span class="invalid-feedback" role="alert">
		                                    <strong>{{ $message }}</strong>
		                                </span>
		                            @enderror
		                        </div>
		                    </div>

		                    <div class="row mb-3">
		                        <label for="password-confirm" class="col-md-4 col-form-label text-md-end">{{ __('general.Confirm_Password') }}</label>

		                        <div class="col-md-8">
		                            <input id="password-confirm" type="password" minlength="6" maxlength="20" class="form-control" name="password_confirmation" required autocomplete="new-password" placeholder="{{ __('general.No_Space') }}">
		                        </div>
		                    </div>
		                </div>
		                <div class="card-footer text-center">
		                    <div class="row">
		                        <button type="submit" class="btn btn-md">
		                            {{ __('general.Register') }}
		                        </button>
		                    </div>
		                </form>
		            </div>
		        </div>
		    </div>
		</div>
	</div>

@endsection

@section('javascript')

<script>
	['username', 'email', 'password', 'password-confirm'].forEach(function(id) {
		document.getElementById(id).addEventListener('keypress', function(e) {
			if (e.key === ' ') {
				e.preventDefault();
			}
		});
	});
</script>

@endsection
