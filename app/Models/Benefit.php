<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Benefit extends Model
{
    //
    protected $table = 'benefits';
    protected $fillable = ['emp_id', 'type_id', 'amount', 'benefit_date', 'created_by', 'updated_by'];

    public function user()
    {
        return $this->belongsTo(User::class, 'emp_id');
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
