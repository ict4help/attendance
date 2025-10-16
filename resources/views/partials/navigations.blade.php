@auth
  @include('partials.navigations_offconvas')
@endauth

<div class="sticky-top"><div class="text-left p-2" style="background: #3F4E5E;"><a href="{{ url('/') }}"><h5><shadow_text>@include('settings.variable')</shadow_text></h5></a></div>
<!-- <div class="text-light text-center" style="background: #3F4E5E;">
{{__('general.Attendance_Management_System')}}
</div> -->

<nav class="navbar sticky-top bg-light border">
  <div class="container-fluid">
      <button class="navbar-toggler" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasExample" aria-controls="offcanvasExample" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="switch">
        @include('components.language-switch')
      </div>
      
      <!-- Authentication Links -->
      <div class="float-end d-flex align-items-center gap-2">
        @guest
            @if (Route::has('login'))
                    <a class="nav-link" href="{{ route('login') }}">{{ __('general.Login') }}</a>
            @endif

            @if (Route::has('register'))
                    <a class="nav-link" href="{{ route('register') }}">{{ __('general.Register') }}</a>
            @endif
        @else
        @endguest
      </div>

      @auth
      <div class="dropdown">
        <button class="btn btn-sm text-secondary dropdown-toggle" style="width: auto;" type="button" data-bs-toggle="dropdown">
          <img src="{{route('uploadIcon.getIconDashboard', ['user-20.png'])}}" class="px-2"></img>{{ Auth::user()->name }}
        </button>
        <ul class="dropdown-menu" style="width: 5rem;">
          <li><a class="dropdown-item text-left text-secondary" href="{{ route('profile.edit') }}">{{ __('general.Profile') }}</a></li>
          <li><hr class="dropdown-divider" style="width: 5rem;"></li>
          <form method="POST" action="{{ route('logout') }}">
              @csrf
            <a class="dropdown-item text-left text-secondary" href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();">{{ __('general.Log_Out') }}</a>
          </form>
        </ul>
      </div>
      @endauth
  </div>
</nav>
</div>