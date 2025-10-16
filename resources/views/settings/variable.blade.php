<?php

use App\Models\Setting;

$appnamedb1 = Setting::orderBy('id', 'desc')->value('appname');
echo $appnamedb1;

/*return [
    'appnamedb' => $appnamedb1
];*/

?>