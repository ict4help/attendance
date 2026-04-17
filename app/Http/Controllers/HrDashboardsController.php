<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\HrDashboardService;

class HrDashboardsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(HrDashboardService $service)
    {
        $monthInput = request('month'); // format: YYYY-MM

        if ($monthInput) {
            [$year, $month] = explode('-', $monthInput);
        } else {
            $year = now()->year;
            $month = now()->month;
        }

        return view('hr.dashboard', [
            'summary' => $service->monthlySummary($month, $year),
            'users' => $service->costPerUser($month, $year),
            'types' => $service->costByType($month, $year),
            'departments' => $service->costByDepartment($month, $year),
            'trend' => $service->monthlyTrend(),

            // 🔥 IMPORTANT
            'month' => $month,
            'year' => $year,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
