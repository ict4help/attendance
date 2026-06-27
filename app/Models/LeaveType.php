<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LeaveType extends Model
{
    use HasFactory;

    protected $table = 'leave_types';
    protected $fillable = ['typename', 'ispaid', 'isworkingday', 'created_by', 'updated_by'];

    public static function boot()
    {
        parent::boot();

        LeaveType::observe(new \App\Observers\UserActionsObserver);
    }
}
