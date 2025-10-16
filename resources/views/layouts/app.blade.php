<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <!-- <title>{{ config('app.name', '') }}</title> -->
        <title>@yield('title', config('app.name'))</title>

        <!-- Google Analytic Scripts -->
        <?php  
            use App\Models\Setting;
            $checkGoogleStatusNR = Setting::orderBy('id', 'desc')->value('googleanalyticstatusnr');
            $googleAnalytic = Setting::orderBy('id', 'desc')->value('googleanalytic');

        ?>

        @if ($checkGoogleStatusNR == '1')
        
           <?php echo($googleAnalytic); ?>
           
        @else
        @endif

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @include('partials.stylesheets')

    </head>

    <body>
        
        @include('partials.navigations')
        @include('partials.messagess')

        <div class="p-3 border bg-light">
            @yield('content')
        </div>
    
        @include('partials.javascripts')

    </body>
</html>
