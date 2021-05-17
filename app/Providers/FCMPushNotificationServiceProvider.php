<?php

namespace App\Providers;

use App;
use Illuminate\Support\ServiceProvider;

class FCMPushNotificationServiceProvider extends ServiceProvider
{
    public function register()
    {
        App::bind('FCM', function () {
            return new \App\Services\FCMPushNotificationService;
        });
    }
    public function boot()
    {
        //
    }
}
