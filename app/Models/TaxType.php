<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TaxType extends Model
{
    //
    protected $table = 'tax_types';
    protected $fillable = ['name', 'is_taxable', 'calc_type', 'status', 'note', 'created_by', 'updated_by'];

    public function createdUser()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updatedUser()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}
