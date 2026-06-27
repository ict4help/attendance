<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Contract extends Model
{
    //
    protected $table = 'contracts';

    protected $fillable = [
        'emp_code',
        'contract_number',             
        'contract_type',
        'start_date',
        'end_date',
        'status',
        'note',
        'created_by',
        'updated_by',
    ];

    public static function boot()
    {
        parent::boot();

        Contract::observe(new \App\Observers\UserActionsObserver);
    }

    public function annexes()
    {
        return $this->hasMany(ContractAnnex::class);
    } 

    public function employee()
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
