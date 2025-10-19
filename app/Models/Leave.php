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
    protected $fillable = ['userid', 'userdepid', 'leavestatus', 'leavetypeid', 'leavedatefrom', 'leavedatefromnr', 'leavedateto', 'leavedatetonr', 'leavedayscount', 'reason', 'approvedby', 'approvedtime', 'created_by', 'updated_by'];

    public function leaveUserName()
    {
        return $this->belongsTo(User::class, 'userid');
    }

    public function leaveType()
    {
        return $this->belongsTo(LeaveType::class, 'leavetypeid');
    }
}
