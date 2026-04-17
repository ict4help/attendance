<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Models\Scopes\ExcludeAdminScope;
use App\Models\Department;
use App\Models\Contract;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'usercode',
        'email',
        'password',
        'roleid',
        'status',
        'depid',
        'salary',
        'language',
        'created_by',
        'updated_by',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    //If you ever need to bypass it use one of the hereunder scopes in MCV:
    // User::withoutGlobalScope(ExcludeAdminScope::class)->get();
    // User::withoutGlobalScopes()->get();
    protected static function booted()
    {
        static::addGlobalScope(new ExcludeAdminScope);
    }

    public function scopeMyDepartment($query)
    {
        return $query->where('depid', auth()->user()->depid);
    }

    public function departments()
    {
        return $this->belongsTo(Department::class, 'depid');
    }

    public function contract()
    {
        return $this->hasMany(Contract::class, 'emp_id');
    }

    public function activeContract()
    {
        return $this->hasOne(Contract::class, 'emp_id')
            ->where('status', 'Active');
    }

    public function expenses()
    {
        return $this->hasMany(Expense::class);
    }
}
