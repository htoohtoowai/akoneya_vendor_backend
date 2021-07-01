<?php

return [
    'name' => "Dev User",
    'email' => "test@gmail.com",
    'unknownEmail' => "unknown@gmail.com",
    'password' => 123456,
    'newPassword' => 2123456,
    'emailLoginType' => "email",
    'quote' => "This is quote.",
    'phoneLoginType' => "phone",
    'phone' => "09112233445",
    'bio' => "This is bio.",
    'address' => "This is address",
    "loginEmail" => "hninoowailwin@tamronnetwork.com",
    "fakeProfile" => "/public/storage/profile_images/fake-profile.png",
    "remark" => 'This is remark',
    'gender' => 'male',
    'dateOfBirth' => '‎1996-01-09',
    "ariconServiceId" => 1,
    "houseKeepingServiceId" => 2,
    "airconServiceName" => "Aircon Service",
    "hkServiceName" => "House Keeping Service",
    "zoneId"=> '14',
    "zoneName"=> "Yangon Region",

    "townshipId"=> 12,
    "townshipName"=> "Hlaing Thar Yar",
    "latitude"=> 122332.4,
    "longitude"=> 3433.544,
    "desireDate"=> "2021-12-18",
    "desireTime"=> "18:14:00",
    "airconType"=> "Split Type",
    "airconPower"=> "1.5hp",
    "serviceName"=> "Aircon installing",
    "orderStatus"=>[
        "pending"=>0,
        "inProgress"=>1,
        "done"=>2,
        "rejected"=>3,
        "cancelled"=>4
    ],
    "totalPrice"=> 55000,
    "vendorInfo"=>[
        'groupName' => 'Air Cleaner',
        'name' => 'Cleaner Company',
        'businessId' => '77777231',
        'businessLogo' => config('mock_data.fakeProfile'),
        'licensePhoto' =>config('mock_data.fakeProfile'),
        'warranty' => '2',
        'email' => 'vendor@gmail.com',
        'phone' => '09234324',
        'address' => 'Hlaing',
    ],
    "hkCompanySubServiceType"=>[
        'name' => 'Cleaner Company',
        'licensePhoto' =>config('mock_data.fakeProfile'),
        'priceUnit' => 'hr'
    ],
    "hkCompanyServiceType"=>[
        'serviceName' => '8 Hr Cleaning',
        'description' =>"Cleaning, stocking and supplying designated facility areas (dusting, sweeping, vacuuming, mopping, cleaning ceiling vents, restroom cleaning etc) Performing and documenting routine inspection and maintenance activities. Carry out heavy cleaning tasks and special projects.",
        'image' =>config('mock_data.fakeProfile'),
        'price' =>9000,
        'detailDesc' =>"Cleaning, stocking and supplying designated facility areas (dusting, sweeping, vacuuming, mopping, cleaning ceiling vents, restroom cleaning etc) Performing and documenting routine inspection and maintenance activities. Carry out heavy cleaning tasks and special projects.",
    ],
    "deviceId"=> "33333333",
    "deviceToken"=> "v1231231232341234",
    "updateDeviceToken"=> "update231231232341234",
    "voucherInfo"=>[
        "voucherCode" => 1000,
        "totalPrice"=> 55000,
        "discountPercent"=> 10,
        "discountAmount"=> 5000,
        "netAmount"=> 55000,
        "activeStatus"=> 0,
        "cancelStatus"=> 1,
        "price"=> 1000,
        "qty"=> 10,
        "lineTotal"=> 55000,
        "description" => 'Voucher Description',
        "serviceTypeIdOne" => 1,
        "serviceTypeIdTwo" => 2,
        "serviceTypeIdThree" => 3,

    ]
    




   
];
