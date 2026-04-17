<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tax extends Model
{
    //
    protected $table = 'taxes';
    protected $fillable = ['emp_id', 'type_id', 'amount', 'expense_date', 'created_by', 'updated_by'];

    public function user()
    {
        return $this->belongsTo(User::class, 'emp_id');
    }

    public function type()
    {
        return $this->belongsTo(TaxType::class);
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
