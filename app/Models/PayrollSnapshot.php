<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use Auth;

class PayrollSnapshot extends Model
{
    //
    protected $table = 'payroll_snapshots';
    protected $fillable = ['emp_code', 'year', 'month', 'contract_id', 'contract_annex_id', 'snapshot_data', 'generated_at', 'created_by', 'updated_by'];

    public static function boot()
    {
        parent::boot();

        PayrollSnapshot::observe(new \App\Observers\UserActionsObserver);
    }
}
