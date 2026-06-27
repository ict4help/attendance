<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\LeaveType;

class Leave extends Model
{
    use HasFactory;

    protected $table = 'leaves';
    protected $fillable = ['emp_code', 'userdepid', 'leavestatus', 'leavetypeid', 'leavedatefrom', 'leavedatefromnr', 'leavedateto', 'leavedatetonr', 'leavedayscount', 'reason', 'approvedby', 'approvedtime', 'created_by', 'updated_by'];

    /**
     * Automatically convert date fields to Carbon instances.
     * No need to call Carbon::parse() in your Blade anymore.
     * ✅ What This Fixes
        $leave->leavedatefrom->month → ✅ works
        $leave->leavedatefrom->format('Y-m-d') → ✅ works
        $leave->leavedatefrom->between($from, $to) → ✅ works
        $leave->approvedtime->diffForHumans() → ✅ works
     */    

    protected $casts = [
        'leavedatefrom' => 'datetime',
        'leavedateto'   => 'datetime',
        'approvedtime'  => 'datetime',
        'created_at'    => 'datetime',
        'updated_at'    => 'datetime',
    ];

    public static function boot()
    {
        parent::boot();

        Leave::observe(new \App\Observers\UserActionsObserver);
    }

    public function scopeMine($query)
    {
        return $query->where('created_by', auth()->id());
    }

    public function scopeDepartment($query)
    {
        return $query->where('userdepid', auth()->user()->depid);
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'emp_code', 'usercode');
    }

    public function type()
    {
        return $this->belongsTo(LeaveType::class, 'leavetypeid');
    }
}
