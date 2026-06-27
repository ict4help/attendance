<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Overtime extends Model
{
    //
    protected $table = 'overtimes';
    protected $fillable = ['emp_code', 'type_id', 'hours', 'overtime_date', 'created_by', 'updated_by'];

    public static function boot()
    {
        parent::boot();

        Overtime::observe(new \App\Observers\UserActionsObserver);
    }

    public function type()
    {
        return $this->belongsTo(OvertimeType::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'emp_code', 'usercode');
    }

    public function createdUser()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updatedUser()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}
