<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Console\Scheduling\Schedule;
use \App\Http\Middleware\LanguageMiddleware;
use \App\Http\Middleware\MaintenanceMode;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        //
        $middleware->web(append: [
            LanguageMiddleware::class,
            MaintenanceMode::class,
        ]);
     
        $middleware->api(prepend: [
            LanguageMiddleware::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })
    ->withSchedule(function (Schedule $schedule) {

        $schedule->command('payroll:generate')
            ->monthlyOn(1, '02:00')
            ->withoutOverlapping();
            
        $schedule->command('payslips:send')
        ->monthlyOn(1, '03:00'); // after payroll

    })->create();
