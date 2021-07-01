<?php

namespace Tests\Feature;
use Tests\TestCase;
use App\Models\Order;
use App\Models\OrderVendor;
use App\Models\ClientDeviceToken;
use App\Models\HousekeepingService\HousekeepingServiceOrderDetail;


class HKCompanyOrderTest extends TestCase
{

    public function setUp(): void
    {
        parent::setUp();
        $this->pendingOrderStatus = config('enums.orderStatus.pending');
        $this->inProgressOrderStatus = config('enums.orderStatus.inProgress');
        $this->doneOrderStatus = config('enums.orderStatus.done');
        $this->rejectedOrderStatus = config('enums.orderStatus.rejected');
        $this->cancelledOrderStatus = config('enums.orderStatus.cancelled');
    }
  
    public function createTsp()
    {
      
    }

    public function createOrderVendors($order)
    {
        return OrderVendor::create(
            [
                'vendor_id' => $this->vendorInfo->id,
                'order_id'  => $order->id,
                'service_category_id'  => $order->service_category_id
            ]
        );
    }

    public function createHKCompanyOrder($orderStatus)
    {

        $this->createVendorAvailableService($this->vendorInfo->id,config('enums.serviceCategory.housekeeping'));

        return Order::create([
            'order_code' => mt_rand(1001,9999),
            'vendor_id' => $this->vendorInfo->id,
            'customer_id' => 1,
            'service_category_id' => config('enums.serviceCategory.housekeeping'),
            'sub_service_category_id'   => $this->createHKCompanyServiceType(config('enums.serviceCategory.housekeeping'))->id,
            'desire_date' => '2021-04-28',
            'desire_time' => '13:00:00',
            'order_status' => $orderStatus,
            'phone' =>  config('mock_data.phone'),
            'address' =>  config('mock_data.address'),
            'zone_id' => 9,
            'township_id' => 1,
            'point' => 200,
            'order_status' => 0 ,
            'address_latitude'  => 33333.56,
            'address_longitude' => 33333.454,
        ]);

        // "subServiceCategoryId" : 2,
        // "serviceTypeId" : 1,
        // "vendorId":3,
        // "desireDate": "2021-05-28",
        // "desireTime": "13:00",
        // "squareFeet" : 5,
        // "zoneId": 14,
        // "townshipId": 12,
        // "address": "Yangon",
        // "addressLatitude":"4.4554",
        // "addressLongitude":".4464",
        // "phone": "09698555593",
        // "point": 0
    }

    public function createHKCompanyOrderDetail($orderStatus)
    {

        return HousekeepingServiceOrderDetail::create([
            'order_id' => ,
            'service_type_id' => ,
            'duration' => 1,
            'note' =>,
            'price'=> ,
            'total_price' =>,  
        ]);

    }

    public function createClientDeviceToken()
    {
        return ClientDeviceToken::create([
            'client_user_id'  => $this->customer->id,
            'device_id'     => '16768E78-E70B-427E-9577-EE491FD03F15',
            'device_token'  => null,
            'device_os_type' => 2,
            'last_activated_at' => '2021-01-06 09:23:33'
        ]);
    }


    public function testConfirmHKComOrderSuccessfully()
    {  

        $orderId = $this->createHKCompanyOrder($this->pendingOrderStatus)->id;

        $requestBody = [
            "orderId"=> $orderId,
            "serviceCategoryId"=>config('enums.serviceCategory.housekeeping'),
            "arrivalTime"=>"13:00",
            "manPower"=>5,
            "vehicle"=>"8H/12345",
            "estDuration"=>2
        ];

        $response = $this->json('POST', 'api/orders/confirm', $requestBody, $this->headers);

        dd($response);

        $response->assertCreated();
        $response->assertJson(
            $this->successJson(
                null,
                $this->createStatusCode,
                $this->createSuccessMsg
            ));    
    }

    public function testDoneHKComOrderSuccessfully()
    {  
       
    }

    public function testCreateVoucherHKComOrderSuccessfully()
    {  
       
    }

    public function testRecreateVoucherHKComOrderSuccessfully()
    {  
       
    }
}
