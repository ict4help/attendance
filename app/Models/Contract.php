<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Contract extends Model
{
    //
    protected $table = 'contracts';

    protected $fillable = [
        'emp_id',
        'base_salary',
        'currency',
        'pay_per_hour',
        'overtime_rate',
        'contract_type',
        'start_date',
        'end_date',
        'status',
        'note',
        'created_by',
        'updated_by',
    ];

    public function employee()
    {
        return $this->belongsTo(User::class, 'emp_id');
    }

    public function currencyName()
    {
        return $this->belongsTo(Currency::class, 'currency');
    }
}
