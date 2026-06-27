<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ExpenseType extends Model
{
    //
    protected $table = 'expense_types';
    protected $fillable = ['name', 'note', 'created_by', 'updated_by'];

    public static function boot()
    {
        parent::boot();

        ExpenseType::observe(new \App\Observers\UserActionsObserver);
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
