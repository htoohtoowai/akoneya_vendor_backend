<?php

namespace App\Services;

use App\Repositories\ClientDeviceTokenRepository;
use App\Facades\FCMPushNotificationFacade;

class CustomerNotificationService
{
    public function __construct(ClientDeviceTokenRepository $clientDeviceTokenRepo)
    {
        $this->clientDeviceTokenRepo = $clientDeviceTokenRepo;
    }

    public function sendOrderNoti($orderId, $customerId, $moduleCode)
    {
        $deviceTokens = [];
        $notificationData = [
            'orderId' => $orderId,
            'notificationTitle' => "New order has been arrived.",
            'notificationBody' => "Tap to view order details.",
            'notificationModuleCode' => $moduleCode
        ];

        $tokens = $this->clientDeviceTokenRepo->getTokenByCustomerId($customerId);
       
        foreach ($tokens as $token) {
            $deviceTokens[] = $token;
        }
       
        if (count($deviceTokens) > 0) {
            FCMPushNotificationFacade::send($deviceTokens, $notificationData);
        }
    }
}
