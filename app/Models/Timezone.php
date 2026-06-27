<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Timezone extends Model
{
    //
    protected $table = 'timezones';
    protected $fillable = ['zone'];

    public static function boot()
    {
        parent::boot();

        Timezone::observe(new \App\Observers\UserActionsObserver);
    }
}
