<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
    use HasFactory;

    public static function boot()
    {
        parent::boot();

        Attendance::observe(new \App\Observers\UserActionsObserver);
    }

}
