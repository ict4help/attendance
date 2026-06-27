<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Benefit extends Model
{
    //
    protected $table = 'benefits';
    protected $fillable = ['benefit_date', 'name', 'benefit_code', 'is_cas', 'is_cass', 'is_taxable', 'amount', 'calc_type', 'status', 'created_by', 'updated_by'];

    public static function boot()
    {
        parent::boot();

        Benefit::observe(new \App\Observers\UserActionsObserver);
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'emp_code', 'usercode');
    }

    public function type()
    {
        return $this->belongsTo(BenefitType::class);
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
