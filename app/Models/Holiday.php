<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Holiday extends Model
{
    use HasFactory;

    protected $table = 'holidays';
    protected $fillable = ['freeday', 'year', 'month', 'day', 'workday', 'created_by', 'updated_by'];

    public static function boot()
    {
        parent::boot();

        Holiday::observe(new \App\Observers\UserActionsObserver);
    }
}
