<?php

return [
    'enablePublishStatus' => 1,
    'privacy' => [
        'public' => 1,
        'friend' => 2,
        'only_me' => 3,
    ],
    'privacyName' => [
        1 => 'public',
        2 => 'friend',
        3 => 'only_me',
    ],
    'mediaType' => [
        'image' => 1,
        'video' => 2,
    ],
    'mediaTypeName' => [
        1 => 'image',
        2 => 'video',
    ],
    'osTypes' => [
        'android' => 1,
        'ios' => 2,
    ],
    'likeStatus' => true,
    'unLikeStatus' => false,
    'followedStatus' => true,
    'unFollowedStatus' => false,
    'perPage' => 10,
    'disableDeletedStatus' => 0,
    'reportType' => [
        'profile' => 1,
        'newsfeed' => 2,
    ],
    'orderStatus' => [
        'pending' => 0,
        'inProgress' => 1,
        'done' => 2,
        'rejected' => 3,
        'cancelled' => 4,
        'customerEditing' => 5,
        'finishCook' => 6,
        'arrivedAtShop' => 7,
        'riderPickup' => 8,
        'completeDelivered' => 10,
        'close' => 11,
        'finishCook' => 6,
        'arrivedAtShop' => 7,
        'riderPickup' => 8,
    ],
    'serviceCategory' => [
        'aircon' => 1,
        'housekeeping' => 2,
        'foodshop' => 3,
        'electrical' => 4,
        'plumbing' => 5,
    ],
    'vendorType' => [
        'freelancer' => 1,
        'company' => 2,
    ],
    'houseKeepingId' => 2,
    'isPackage' => 1,
    'inProgressOrderStatus' => 1,
    'isIndividual' => 1,
    'enableCalculatePoint' => 1,
    'voucherStatus' => [
        'success' => 0,
        'cancle' => 1,
    ],
    'deliveryFee' => '2500',
    'foodShop' => [
        'mealTypes' => [
            '1' => 'breakfast',
            '2' => 'lunch',
            '3' => 'dinner',
            '4' => 'snack',
        ],

        'timeSetup' => [
            'openingDaily' => 0,
            'weeklyCloseDate' => 1,
            'daily' => 'Mon,Tue,Wed,Thu,Fri,Sat,Sun',
        ],
        'openCloseStatus' => [
            'open' => 0,
            'closeForToday' => 1,
            'temporaryClose' => 2,
            'closeByDateRange' => 3,
        ],
        'reportFilterStatus' => [
            'today' => 1,
            'weekly' => 2,
            'monthly' => 3,
            'yearly' => 4,
            'dateRange' => 5,
        ],
        'sortingForReport' => [
            'amount' => 1,
            'quantity' => 2,
        ],
        'orderListType' => [
            'all' => 0,
            'success' => 1,
            'cancel' => 2,
        ],
        'reportMonthLimit' => 3,
    ],
    'riderType' => [
        'akoneyaDeliver' => 1,
        'selfDeliver' => 2,
    ],
    'orderType' => [
        'deliver' => 1,
        'pickup' => 2,
    ],
    'survey' => [
        'notSurvey' => 0,
        'survey' => 1,
        'pending' => 2,
        'done' => 3,
    ],
    'quotation' => [
        'createdByVendor' => 0,
        'sendToCustomer' => 1,
        'rejectCustomer' => 2,
        'acceptCustomer' => 3,
        'rejectOperator' => 4,
        'acceptOperator' => 5,
        'acceptVendor' => 6,
    ],
    'voucher' => [
        'createdByVendor' => 0,
        'sendToCustomer' => 1,
        'PaidVoucherByCustomer' => 2,
    ],
    'order' => [
        'pending' => 0,
        'confirmed' => 1,
        'done' => 2,
    ],
    'riderOrderStatus' => [
        'acceptedOrder' => 1,
        'arrivedAtShop' => 2,
        'completeDeliver' => 3,
        'deniedOrder' => 4,
    ],
    'reportStatus' => [
        2 => 'Success',
        10 => 'Success',
        11 => 'Success',
        4 => 'Cancel',
        0 => 'Success',
        1 => 'Success',
    ],
    'notiCategoryId' => [
        'aircon' => 3,
        'housekeeping' => 4,
        'foodshop' => 5,
        'electrical' => 7,
        'plumbing' => 8
    ],
    'voucherType' => [
        'orderInvoice' => 1,
        'surveyInvoice' => 2
    ],
    'rewardExpCategory' => [
        'firstSuccessOrder' => 2,
        'newSuccessOrder' => 3
    ],
    'rewardPointCategory' => [
        'successOrder' => 1
    ],
];
