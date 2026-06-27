<?php

namespace App\Observers;

use Auth;
use App\Models\UserAction;
use Request;

class UserActionsObserver
{
    //
    public function saved($model)
    {
        if ($model->wasRecentlyCreated == true) {
            // Data was just created
            $action = 'created';
        } else {
            // Data was updated
            $action = 'updated';
        }
        if (Auth::check()) {
            UserAction::create([
                'user_id'      => Auth::user()->id,
                'user_code'      => Auth::user()->usercode,
                'action'       => $action,
                'app_table' => $model->getTable(),
                'ip'    => Request::ip(),
                'model_id'    => $model->id
            ]);
        }
    }


    public function deleting($model)
    {
        if (Auth::check()) {
            UserAction::create([
                'user_id'      => Auth::user()->id,
                'user_code'      => Auth::user()->usercode,
                'action'       => 'deleted',
                'app_table' => $model->getTable(),
                'ip'    => Request::ip(),
                'model_id'    => $model->id
            ]);
        }
    }
}
