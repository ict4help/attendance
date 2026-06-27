<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Auth;

class UserAction extends Model
{
    //
    protected $table = 'user_actions';
    protected $fillable = ['action', 'app_table', 'model_id', 'ip', 'user_id', 'user_code'];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_code');
    }
}
