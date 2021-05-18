<?php

namespace App\Facades;

use Illuminate\Support\Facades\Facade;

class FCMPushNotificationFacade extends Facade
{
    protected static function getFacadeAccessor()
    {
        return 'FCM';
    }
}
