<?php

namespace App\Models\Scopes;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Scope;

class ExcludeAdminScope implements Scope
{
    // We canot use this scope as withoutGlobalScopes() because we get failed on - These credentials do not match our records.
    //Until we find a solution we keep it uncomment and use in Controller... the User Scope NotAdminSystem()
    public function apply(Builder $builder, Model $model)
    {
        $builder->where('roleid', '!=', 'Admin')
                ->where('email', '!=', 'system@admin.com');
    }
}