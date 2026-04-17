<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payroll extends Model
{
    //
    protected $table = 'payrolls';

    protected $fillable = [
        'emp_id',
        'year',
        'month',
        'workedhours',
        'overtime',
        'paidleavedays',
        'unpaidleavedays',
        'mealticketsnet',
        'brut',
        'tax',
        'net',
        'created_by',
        'updated_by',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'emp_id');
    }
}
