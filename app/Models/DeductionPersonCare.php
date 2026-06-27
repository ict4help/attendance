<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DeductionPersonCare extends Model
{
    //
    protected $table = 'deduction_person_cares';
    protected $fillable = ['deduction_pc_date', 'income_gross_from', 'income_gross_to', 'nopc', 'onepc', 'twopc', 'threepc', 'fourpc', 'created_by', 'updated_by'];

    public static function boot()
    {
        parent::boot();

        DeductionPersonCare::observe(new \App\Observers\UserActionsObserver);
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
