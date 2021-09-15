<?php

namespace App\Services;

use App\Repositories\RiderDeviceTokenRepository;
use App\Repositories\VendorInformationRepository;
use App\Facades\FCMPushNotificationFacade;
use App\Models\Foods\RiderNotification;

class RiderNotificationService
{
    public function __construct(RiderDeviceTokenRepository $riderDeviceTokenRepo, VendorInformationRepository $vendorInformationRepository, RiderNotification $riderNotiModel)
    {
        $this->riderDeviceTokenRepo = $riderDeviceTokenRepo;
        $this->vendorInformationRepository = $vendorInformationRepository;
        $this->riderNotiModel = $riderNotiModel;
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

        $riderData = json_encode([
			'vendorId' => $authId,
			'distance' => $notiRider->distance
		]);
        $this->riderNotiModel->create([
            'rider_id'=> $notiRider->id,
            'order_id'=> $order->id,
            'data' => $riderData,
            'created_at' => now()   
        ]);
        
        $tokens = $this->riderDeviceTokenRepo->getTokenByRiderId($notiRider->id);
        foreach ($tokens as $token) {
            $deviceTokens[] = $token;
        }
       
        if (count($deviceTokens) > 0) {
            FCMPushNotificationFacade::send($deviceTokens, $extraNotiData);
        }

        
    }

}
