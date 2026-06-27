<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OvertimeType extends Model
{
    //
    protected $table = 'overtime_types';
    protected $fillable = ['name', 'is_taxable', 'amount', 'calc_type', 'status', 'note', 'created_by', 'updated_by'];

    public static function boot()
    {
        parent::boot();

        OvertimeType::observe(new \App\Observers\UserActionsObserver);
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
