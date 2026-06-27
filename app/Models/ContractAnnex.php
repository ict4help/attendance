<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContractAnnex extends Model
{
    //
    protected $table = 'contract_annexes';

    protected $fillable = [     
        'contract_id',
        'start_date',
        'end_date',
        'status',
        'base_salary',
        'currency_id',
        'hours_per_day ',
        'vacation',
        'pers_care',
        'child_study',
        'fidelity ',
        'transport ',
        'created_by',
        'updated_by',
    ];

    public static function boot()
    {
        parent::boot();

        ContractAnnex::observe(new \App\Observers\UserActionsObserver);
    }

    public function contract()
    {
        return $this->belongsTo(Contract::class);
    }

    public function currency()
    {
        return $this->belongsTo(Currency::class, 'currency_id');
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
