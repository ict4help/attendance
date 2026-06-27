<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    use HasFactory;

    protected $table = 'settings';
    protected $fillable = ['appname', 'appstatus', 'license', 'imgheight', 'imgwidth', 'sitepath', 'cron_email', 'showdoc', 'showdescr', 'timezone', 'cronjobartisancommand', 'appversion', 'created_by', 'updated_by'];

    public static function boot()
    {
        parent::boot();

        Setting::observe(new \App\Observers\UserActionsObserver);
    }

}
