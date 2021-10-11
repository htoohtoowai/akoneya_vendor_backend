<?php

namespace App\Services;

use App\Repositories\ServiceCategoryRepository;
use App\Repositories\ClientNotificationCategoryRepository;
use App\Repositories\ClientNotificationRepository;
use App\Repositories\ClientDeviceTokenRepository;
use App\Repositories\VendorInformationRepository;
use App\Facades\FCMPushNotificationFacade;

class CustomerNotificationService
{
    public function __construct(ClientDeviceTokenRepository $clientDeviceTokenRepo, VendorInformationRepository $vendorInformationRepository, ClientNotificationRepository $notiRepo, ClientNotificationCategoryRepository $notiCategoryRepo, ServiceCategoryRepository $serviceCategoryRepo)
    {
        $this->notiRepo = $notiRepo;
        $this->serviceCategoryRepo = $serviceCategoryRepo;
        $this->notiCategoryRepo = $notiCategoryRepo;
        $this->clientDeviceTokenRepo = $clientDeviceTokenRepo;
        $this->vendorInformationRepository = $vendorInformationRepository;
    }

    public function sendOrderNoti($order, $comment)
    {
        $data = json_encode([
            'userId' => $order->vendor_id,
            'orderId' => $order->id,
            'postId' => null,
            'commentId' => $comment->id,
            'repliedCommentId' => null
        ]);

        $serviceCategory = $this->serviceCategoryRepo->getById($order->service_category_id);
        $this->notiRepo->create([
            'client_noti_category_id' => $serviceCategory->client_noti_category_id,
            'title' => 'commented on your order.',
            'body' => $comment->comment,
            'client_user_id' => $order->customer_id,
            'data' => $data
        ]);
        
        $notiCategory = $this->notiCategoryRepo->getModuleCodeByServiceId($serviceCategory->client_noti_category_id);
        $vendorName = $this->vendorInformationRepository->getById($order->vendor_id)->name;
        $extraNotiData = [
            'order' => [
                'id' => $order->id
            ],
            'notification' => [
                'moduleCode' => $notiCategory->module_code
            ],
            'title' => $vendorName." commented on your order.",
            'body' => $comment->comment
        ];
        $deviceTokens = [];
        $tokens = $this->clientDeviceTokenRepo->getTokenByCustomerId($order->customer_id);
        foreach ($tokens as $token) {
            $deviceTokens[] = $token;
        }
       
        if (count($deviceTokens) > 0) {
            FCMPushNotificationFacade::send($deviceTokens, $extraNotiData);
        }
    }

    public function sendConfirmOrderNoti($order, $notiCategoryId)
    {
        $data = json_encode([
            'userId' => $order->vendor_id,
            'orderId' => $order->id,
            'postId' => null,
            'commentId' => null,
            'repliedCommentId' => null
        ]);
        
        $this->notiRepo->create([
            'client_noti_category_id' => $notiCategoryId,
            'title' => "accepted your order.",
            'body' => "Order has been accepted.",
            'client_user_id' => $order->customer_id,
            'data' => $data
        ]);

        $notiCategory = $this->notiCategoryRepo->getModuleCodeByServiceId($notiCategoryId);
        $vendorName = $this->vendorInformationRepository->getById($order->vendor_id)->name;
        
        $extraNotiData = [
            'order' => [
                'id' => $order->id
            ],
            'notification' => [
                'moduleCode' => $notiCategory->module_code
            ],
            'title' => $vendorName." accepted your order.",
            'body' => "Order has been accepted."
        ];
        $deviceTokens = [];
        $tokens = $this->clientDeviceTokenRepo->getTokenByCustomerId($order->customer_id);
        
        foreach ($tokens as $token) {
            $deviceTokens[] = $token;
        }

        if (count($deviceTokens) > 0) {
            FCMPushNotificationFacade::send($deviceTokens, $extraNotiData);
        }
    }
}
