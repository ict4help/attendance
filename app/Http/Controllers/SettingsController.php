<?php

namespace App\Http\Controllers;

//use Illuminate\Http\Request;
use Illuminate\Support\Facades\Request;
use App\Models\Setting;
use DB;
use Auth;

class SettingsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $ids = DB::table('settings')->max('id');
        
        return redirect()->route('setting.edit', [$ids]);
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
        $settings = Setting::findOrFail($id);

        return view('settings.edit', compact('settings'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
        $request = Setting::findOrFail($id);

        $request->appname = Request::get('appname');
        $request->appstatus = Request::get('appstatus');        
        $request->updated_by = Auth::user()->id;

        $request->save();

        return redirect()->back()->with('success', __('general.Updated_Successfully'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

    public function toggleMaintenance(Request $request)
    {
        $setting = Setting::first();

        // Toggle maintenance mode
        $setting->appstatus = $setting->appstatus === 'Enabled' ? 'Disabled' : 'Enabled';
        $setting->save();

        return back()->with('success', 'Maintenance mode updated successfully!');
    }
}
