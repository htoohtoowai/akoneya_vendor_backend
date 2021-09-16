<?php

namespace App\Services;

use App\Repositories\ClientDeviceTokenRepository;
use App\Repositories\VendorInformationRepository;
use App\Facades\FCMPushNotificationFacade;

class CustomerNotificationService
{
    public function __construct(ClientDeviceTokenRepository $clientDeviceTokenRepo, VendorInformationRepository $vendorInformationRepository)
    {
        $this->clientDeviceTokenRepo = $clientDeviceTokenRepo;
        $this->vendorInformationRepository = $vendorInformationRepository;
    }

    public function sendOrderNoti($order, $comment)
    {
        $vendorName = $this->vendorInformationRepository->getById($order->vendor_id)->name;
        $deviceTokens = [];
        $extraNotiData = [
            'order' => [
                'id' => $order->id
            ],
            'notification' => [
                'moduleCode' => $order->service_category_id
            ],
            'title' => $vendorName." accepted your order.",
            'body' => $comment
        ];

        $tokens = $this->clientDeviceTokenRepo->getTokenByCustomerId($order->customer_id);
        foreach ($tokens as $token) {
            $deviceTokens[] = $token;
        }
       
        if (count($deviceTokens) > 0) {
            FCMPushNotificationFacade::send($deviceTokens, $extraNotiData);
        }
    }

    public function sendConfirmOrderNoti($order)
    {
        $vendorName = $this->vendorInformationRepository->getById($order->vendor_id)->name;      
        $deviceTokens = [];
        $extraNotiData = [
            'order' => [
                'id' => $order->id
            ],
            'notification' => [
                'moduleCode' => $order->service_category_id
            ],
            'title' => $vendorName." accepted your order.",
            'body' => "Order has been accepted."
        ];

        $tokens = $this->clientDeviceTokenRepo->getTokenByCustomerId($order->customer_id);
        
        foreach ($tokens as $token) {
            $deviceTokens[] = $token;
        }

        if (count($deviceTokens) > 0) {
            FCMPushNotificationFacade::send($deviceTokens, $extraNotiData);
        }

    }
}
