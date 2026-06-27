<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Vacation extends Model
{
    //
    protected $table = 'vacations';
    protected $fillable = ['emp_code', 'days', 'vacation_date', 'created_by', 'updated_by'];

    public static function boot()
    {
        parent::boot();

        Vacation::observe(new \App\Observers\UserActionsObserver);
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
