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

        @if(isset($appMaintenanceStatus) && $appMaintenanceStatus === 'Enabled' && Auth::check() && Auth::user()->roleid === 'Admin')
            <div class="alert alert-warning d-flex justify-content-between align-items-center mb-0" style="border-radius:0;">
                <span class="fw-bold">
                    ⚠️ The site is currently in maintenance mode. Normal users cannot access the site.
                </span>
                <form method="POST" action="{{ route('admin.maintenance.toggle') }}" class="mb-0">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-outline-{{ $appMaintenanceStatus === 'Enabled' ? 'danger' : 'success' }}">
                        {{ $appMaintenanceStatus === 'Enabled' ? 'Disable' : 'Enable' }}
                    </button>
                </form>
            </div>
        @endif

    </head>

    <body class="bg-light">

        @include('partials.navigations') {{-- navbar with toggle button inside --}}

        {{-- Left Sidebar (desktop only) --}}
        @auth
        <div class="sidebar bg-light border-end position-fixed d-none d-lg-block" style="width: 14rem; height: 100vh; overflow-y: auto;">
            @include('partials.sidebarleft')
        </div>
        @endauth

        {{-- Offcanvas Sidebar (mobile only) --}}
        @auth
        <div class="offcanvas offcanvas-start d-lg-none" tabindex="-1" id="offcanvasSidebar" aria-labelledby="offcanvasSidebarLabel">
            <div class="offcanvas-header">
                <h5 class="offcanvas-title" id="offcanvasSidebarLabel">{{ __('general.Menu') }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
            </div>
            <div class="offcanvas-body p-0">
                @include('partials.sidebarleft')
            </div>
        </div>
        @endauth

        {{-- Main Wrapper --}}
        <div class="main-wrapper" style="@auth margin-left: 14rem; @endauth">
            <div class="p-2">@include('partials.messagess')</div>
            <div class="container-fluid p-3 bg-light">@yield('content')</div>
        </div>

        @include('partials.javascripts')
    </body>

</html>
