<?php

namespace App\Http\Controllers;

//use Illuminate\Http\Request;
use Illuminate\Support\Facades\Request;
use Carbon\Carbon;
use App\Models\Holiday;
use DB;
use Auth;

class HolidaysController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $count = DB::table('holidays')->count();

        $filter = Request::get('filteryear');

        if ($filter != null) {
            $holidays = Holiday::orderBy('id', 'desc')->whereYear('freeday', date($filter))->orderBy('freeday', 'asc')->get();
        }else{
            $holidays = Holiday::whereYear('freeday', date('Y'))->whereMonth('freeday', date('m'))->orderBy('freeday', 'asc')->get();
        }

        return view('holidays.index', compact('count', 'holidays'));
    }

    public function showAll()
    {
        //
        $count = DB::table('holidays')->count();
        $holidays = Holiday::orderBy('id', 'asc')->get();

        return view('holidays.index', compact('count', 'holidays'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        $holidays = DB::table('holidays')->orderBy('id', 'desc')->get();

        return view('holidays.create', compact('holidays'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $freeday = Request::get('freeday');
        $workday = Request::get('workday');
        $dates = explode(",", $freeday);

        foreach ($dates as $date) { 

            $dateparse = Carbon::parse($date);
            $year = date('Y', strtotime($dateparse));
            $month = date('m', strtotime($dateparse));
            $day = date('d', strtotime($dateparse));
            //dd($month);           

            $daycheck = Holiday::where('year', $year)->where('month', $month)->where('day', $day)->value('day'); //check if exist record of day for the registered month
            $workdayscheck = Holiday::where('year', $year)->where('month', $month)->value('workday'); //check if exist record of workday for the registered month
            // dd($daycheck);

            // We check if the day is already registered
            if ($year == date('Y') AND $month == date('m') AND $day == $daycheck) {

            // We check if the workday is already registered
            }elseif ($year == date('Y') AND $month == date('m') AND $workdayscheck == null) {

                $request = new Holiday;

                $request->freeday = $date;
                $request->year = $year;
                $request->month = $month;
                $request->day = $day;
                $request->workday = $workday;
                $request->created_by = Auth::user()->id;
                $request->updated_by = Auth::user()->id;

                $request->save();

            }elseif ($year == date('Y') AND $month == date('m') AND $workdayscheck != null) {

                $request = new Holiday;

                $request->freeday = $date;
                $request->year = $year;
                $request->month = $month;
                $request->day = $day;
                $request->workday = $workdayscheck;
                $request->created_by = Auth::user()->id;
                $request->updated_by = Auth::user()->id;

                $request->save();

            }

        }        

        return redirect()->route('holiday.index')->with('success', __('general.Created_Successfully'));
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
        $holidays = Holiday::findOrFail($id);

        return view('holidays.show', compact('holidays'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
        $holidays = Holiday::findOrFail($id);

        return view('holidays.edit', compact('holidays'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
        $request = Holiday::findOrFail($id);
        
        $freeday = Request::get('freeday');
        $workday = Request::get('workday');
        $dates = explode(",", $freeday);

        foreach ($dates as $date) { 

            $dateparse = Carbon::parse($date);
            $year = date('Y', strtotime($dateparse));
            $month = date('m', strtotime($dateparse));
            $day = date('d', strtotime($dateparse));
            //dd($month);           

            $workdayscheck = Holiday::where('year', $year)->where('month', $month)->value('workday'); //check if exist record of workday for the registered month
            //dd($workdayscheck);

            if ($year == date('Y') AND $month == date('m') AND $workdayscheck == null) {

                $request->freeday = $date;
                $request->year = $year;
                $request->month = $month;
                $request->day = $day;
                $request->workday = $workday;

                $request->save();

            }elseif ($year == date('Y') AND $month == date('m') AND $workdayscheck != null) {

                $request->freeday = $date;
                $request->year = $year;
                $request->month = $month;
                $request->day = $day;
                $request->workday = $workdayscheck;

                $request->save();

            }

        }

        return redirect()->route('holiday.index')->with('success', __('general.Updated_Successfully'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
        $holidays = Holiday::findOrFail($id);

            $holidays->delete();

        return redirect()->route('holiday.index')->with('success', __('general.Deleted_Successfully'));
    }
}
