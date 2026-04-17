<?php

namespace App\Models\Scopes;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Scope;

class ExcludeAdminScope implements Scope
{
    public function apply(Builder $builder, Model $model)
    {
        $builder->where('roleid', '!=', 'Admin')
                ->where('email', '!=', 'system@admin.com');
    }
}