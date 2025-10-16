{{-- Header bar (always visible) --}}
<!-- <div class="sticky-top" style="@auth margin-left: 14rem; @endauth"> -->
<div class="sticky-top">
    <div class="text-left p-2" style="background: #3F4E5E;">
        <a href="{{ url('/') }}">
            <h5><shadow_text>@include('settings.variable')</shadow_text></h5>
        </a>
    </div>

    <nav class="navbar sticky-top bg-light border">
        <div class="container-fluid">
          {{-- Sidebar toggle button (only visible on small screens) --}}
          @auth
            <button class="btn btn-outline-secondary d-lg-none me-2" type="button" 
                    data-bs-toggle="offcanvas" data-bs-target="#offcanvasSidebar" aria-controls="offcanvasSidebar">
                <i class="bi bi-list fs-6"></i>
            </button>
          @endauth

            {{-- Language switcher --}}
            <div class="switch">
                @include('components.language-switch')
            </div>

            {{-- Authentication Links --}}
            <div class="float-end d-flex align-items-center gap-2">
                @guest
                    @if (Route::has('login'))
                        <a class="nav-link" href="{{ route('login') }}">{{ __('general.Login') }}</a>
                    @endif
                    @if (Route::has('register'))
                        <a class="nav-link" href="{{ route('register') }}">{{ __('general.Register') }}</a>
                    @endif
                @else
                    <div class="dropdown">
                        <button class="btn btn-sm text-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                            <img src="{{ route('uploadIcon.getIconDashboard', ['user-20.png']) }}" class="px-2">
                            {{ Auth::user()->name }}
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li>
                                <a class="dropdown-item text-secondary" href="{{ route('profile.edit') }}">
                                    {{ __('general.Profile') }}
                                </a>
                            </li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <a class="dropdown-item text-secondary" href="{{ route('logout') }}"
                                       onclick="event.preventDefault(); this.closest('form').submit();">
                                       {{ __('general.Log_Out') }}
                                    </a>
                                </form>
                            </li>
                        </ul>
                    </div>
                @endguest
            </div>
        </div>
    </nav>
</div>
