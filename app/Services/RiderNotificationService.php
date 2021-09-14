<?php

namespace App\Services;

use App\Repositories\RiderDeviceTokenRepository;
use App\Repositories\VendorInformationRepository;
use App\Facades\FCMPushNotificationFacade;

class RiderNotificationService
{
    public function __construct(RiderDeviceTokenRepository $riderDeviceTokenRepo, VendorInformationRepository $vendorInformationRepository)
    {
        $this->riderDeviceTokenRepo = $riderDeviceTokenRepo;
        $this->vendorInformationRepository = $vendorInformationRepository;
    }

    public function sendRiderNoti($notiRider,$order,$authId,$foodShop)
    {
        $deviceTokens = [];
        $extraNotiData = [
            'order' => [
                'id' => $order->id
            ],
            'notification' => [
                'moduleCode' => $order->service_category_id
            ],
            'title' => $foodShop->name." send order for you.",
            'body' => "Order Send "
        ];
        $tokens = $this->riderDeviceTokenRepo->getTokenByRiderId($notiRider->id);
        foreach ($tokens as $token) {
            $deviceTokens[] = $token;
        }
       
        if (count($deviceTokens) > 0) {
            FCMPushNotificationFacade::send($deviceTokens, $extraNotiData);
        }

        
    }

}
