<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <!-- <title>{{ config('app.name', '') }}</title> -->
        <title>@yield('title', config('app.name'))</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @include('partials.stylesheets')

    </head>

    <body style="background: #3F4E5E;">        

        {{-- Left Sidebar (desktop only) --}}
        @auth
        <div class="sidebar shadow border-end fixed-top d-none d-lg-block" style="width: 15rem; height: 100vh; overflow-y: auto; background: #3F4E5E;">
            @include('layouts.sidebarleft')
        </div>
        @endauth

        {{-- Offcanvas Sidebar (mobile only) --}}
        @auth
        <div class="offcanvas offcanvas-start d-lg-none" tabindex="-1" id="offcanvasSidebar" aria-labelledby="offcanvasSidebarLabel" style="width: 15rem; background: #3F4E5E;">
            <div class="offcanvas-header">
                <!-- <h5 class="offcanvas-title" id="offcanvasSidebarLabel">{{ __('general.Menu') }}</h5> -->
                <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
            </div>
            <div class="offcanvas-body p-0">
                @include('layouts.sidebarleft')
            </div>
        </div>
        @endauth

        {{-- Main Wrapper --}}
        <div class="main-wrapper d-flex flex-column min-vh-100" style="@auth margin-left: 15rem; @endauth">
            <div class="sticky-top">
                @if(isset($appMaintenanceStatus) && $appMaintenanceStatus === 'Enabled' && Auth::check() && Auth::user()->roleid === 'Admin')
                    <div class="alert alert-warning d-flex justify-content-between align-items-center mb-0" style="border-radius:0;">
                        <span>
                            ⚠️ The site is currently in maintenance mode. Only Admin can access the site.
                        </span>
                        <form method="POST" action="{{ route('admin.maintenance.toggle') }}" class="mb-0">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-{{ $appMaintenanceStatus === 'Enabled' ? 'danger' : 'success' }}">
                                {{ $appMaintenanceStatus === 'Enabled' ? 'Disable Maintenance' : 'Enable Maintenance' }}
                            </button>
                        </form>
                    </div>
                @endif

                @include('layouts.navigations') {{-- navbar with toggle button inside --}}
            </div>

            {{-- CONTENT (this grows) --}}
            <div class="p-3 flex-grow-1">
                @include('partials.messagess')

                <div class="text-light" style="background: #3F4E5E;">
                    @yield('content')
                </div>
            </div>

            {{-- FOOTER (always bottom, never overlapping) --}}
            <footer class="px-4 p-4 mt-auto" style="color: #9eaaba;">
                <div class="d-flex justify-content-between">
                    <div>
                        <a href="{{ url('/') }}">
                            Copyright &copy; {{ date('Y') }}
                            <span>{{ $appSetting->appname ?? '' }}</span>
                        </a>
                    </div>

                    <div>
                        <span id="weekday"></span> | <span id="live-clock"></span>
                    </div>
                </div>
            </footer>
        </div>

        @include('partials.javascripts')
    </body>

</html>
