<?php

namespace App\Services;

class FCMPushNotificationService
{
    public function send($deviceTokens, $extraNotiData)
    {
        // dd("here");
        // $extraNotiData = [
        //     'order' => [
        //         'id' => $data['orderId']
        //     ],
        //     'notification' => [
        //         'moduleCode' => $data['notificationModuleCode']
        //     ],
        //     'title' => $data['notificationTitle'],
        //     'body' => $data['notificationBody']
        // ];

        $fields = [
            'registration_ids' => $deviceTokens,
            "content_available" => true,
            'android' => [
                "priority" => "high",
            ],
            'apns' => [
                "headers" => [
                    "apns-priority" => "10",
                ],
            ],
            'notification' => [
                'title' => $extraNotiData['title'],
                'body' => $extraNotiData['body'],
                'sound' => true,
            ],
            'data' => $extraNotiData,
        ];
        $headers = [
            'Content-Type: application/json',
            'Authorization: key=' . config('services.fcm.key'),
        ];

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, config('services.fcm.url'));
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($fields));
        $result = curl_exec($ch);
        
        if ($result === false) {
            die('FCM Send Error: ' . curl_error($ch));
        }
        curl_close($ch);

        
        
    }
}
