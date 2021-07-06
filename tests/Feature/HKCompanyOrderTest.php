<?php

namespace Tests\Feature;
use Tests\TestCase;
use App\Models\Order;
use App\Models\OrderVendor;
use App\Models\ClientDeviceToken;
use App\Models\HousekeepingService\HousekeepingServiceOrderDetail;
use App\Models\Service\ServicePrice;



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
        $this->serviceCategory = $this->createServiceCategory();
        $this->hkId = config('enums.serviceCategory.housekeeping');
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

        $this->createVendorAvailableService($this->vendorInfo->id,$this->hkId);

        $order = Order::create([
            'order_code' => mt_rand(1001,9999),
            'vendor_id' => $this->vendorInfo->id,
            'customer_id' => 1,
            'service_category_id' => $this->hkId,
            'sub_service_category_id'   => $this->createHKCompanyServiceType($this->hkId)->id,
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

        $serviceTypeId = $this->createHKCompanyOrderDetail($order->id);

        $this->createHKCompanyServicePrice($this->vendorInfo->id, $this->hkId, $serviceTypeId);

        return $order;
    }

    public function createHKCompanyOrderDetail($orderId)
    {
        $subServiceCategoryId =  $this->createHKCompanySubServiceCategory->id;

        $serviceTypeId = $this->createHKCompanyServiceType($subServiceCategoryId)->id;

        HousekeepingServiceOrderDetail::create([
            'order_id' => $orderId,
            'service_type_id' => $serviceTypeId,
            'duration' => 1,
            'note' =>"notes",
            'price'=>200 ,
            'total_price' => 200,  
        ]);

        return $serviceTypeId;

    }

    public function createHKCompanyServicePrice($vendorId,$categoryId,$serviceTypeId)
    {

        ServicePrice::create([
            'service_category_id' =>$categoryId,
            'service_type_id' => $serviceTypeId,
            'vendor_id' =>$vendorId,
            'price' =>"notes",
            'qty'=>200 ,
            'unit' => 200,  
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
            "serviceCategoryId"=>$this->hkId,
            "arrivalTime"=>"13:00",
            "manPower"=>5,
            "vehicle"=>"8H/12345",
            "estDuration"=>2
        ];

        $response = $this->json('POST', 'api/orders/confirm', $requestBody, $this->headers);

        $response->assertCreated();
        $response->assertJson(
            $this->successJson(
                null,
                $this->createStatusCode,
                $this->createSuccessMsg
            ));    
    }

   
}
