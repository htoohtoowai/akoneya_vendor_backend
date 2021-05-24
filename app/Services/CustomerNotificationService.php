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
        $notificationData = [
            'orderId' => $order->id,
            'notificationTitle' => $vendorName." commented on your order.",
            'notificationBody' => $comment,
            'notificationModuleCode' => $order->service_category_id
        ];

        $tokens = $this->clientDeviceTokenRepo->getTokenByCustomerId($order->customer_id);
        foreach ($tokens as $token) {
            $deviceTokens[] = $token;
        }
       
        if (count($deviceTokens) > 0) {
            FCMPushNotificationFacade::send($deviceTokens, $notificationData);
        }
    }

    public function sendConfirmOrderNoti($order)
    {
        $vendorName = $this->vendorInformationRepository->getById($order->vendor_id)->name;      
        $deviceTokens = [];
        $notificationData = [
            'orderId' => $order->id,
            'notificationTitle' => $vendorName." accepted your order.",
            'notificationBody' => "Order has been accepted.",
            'notificationModuleCode' => $order->service_category_id
        ];

        $tokens = $this->clientDeviceTokenRepo->getTokenByCustomerId($order->customer_id);
        
        foreach ($tokens as $token) {
            $deviceTokens[] = $token;
        }

        if (count($deviceTokens) > 0) {
            FCMPushNotificationFacade::send($deviceTokens, $notificationData);
        }

    }
}
