<?php

namespace Tests\Feature;

use App\Models\ClientDeviceToken;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\Order;
use App\Models\OrderVendor;

class AirconOrderTest extends TestCase
{
    public function setUp(): void
    {
        parent::setUp();
        $this->createMsg = trans('message.createMsg');

    }

    public function createOrderVendorsSuccessfully($order)
    {
        return OrderVendor::create(
            [
                'vendor_id' => $this->vendorInfo->id,
                'order_id'  => $order->id,
                'service_category_id'  => $order->service_category_id
            ]
        );
    }

    public function createAirConServiceOrder($status)
    {
        return Order::create([
            'order_code' => mt_rand(1001,9999),
            'vendor_id' => $this->vendorInfo->id,
            'customer_id' => 1,
            'service_category_id' => config('order_data.serviceCatId'),
            'sub_service_category_id'   => 1,
            'desire_date' => '2021-04-28',
            'desire_time' => '13:00:00',
            'phone' =>  config('mock_data.phone'),
            'address' =>  config('mock_data.address'),
            'zone_id' => 9,
            'township_id' => 1,
            'point' => 200,
            'order_status' => $status ,
            'address_latitude'  => 33333.56,
            'address_longitude' => 33333.454,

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

    public function CreateHouseKeepingServiceOrderSuccessfully()
    {
        return Order::create([
            'order_code' => mt_rand(1001,9999),
            'vendor_id' => $this->vendorInfo->id,
            'customer_id' => $this->customer->id,
            'service_category_id' => config('order_data.serviceCatId'),
            'sub_service_category_id'   => 0,
            'desire_date' => '2021-04-28',
            'desire_time' => '13:00:00',
            'order_status' => 0,
            'phone' =>  config('mock_data.phone'),
            'address' =>  config('mock_data.address'),
            'zone_id' => 9,
            'township_id' => 1,
            'point' => 200,
            'order_status' => 0 ,
            'address_latitude'  => 33333.56,
            'address_longitude' => 33333.454,

        ]);
    }

    public function testConfirmOrderSuccessfully()
    {
        $this->pendingAirConServiceOrder = $this->createAirConServiceOrder(config('enums.orderStatus.pending'));
        $this->createOrderVendorsSuccessfully($this->pendingAirConServiceOrder);

        $requestBody = [
            'orderId' =>  $this->pendingAirConServiceOrder->id,
            'serviceCategoryId' => $this->pendingAirConServiceOrder->service_category_id,
            'arrivalTime' => $this->pendingAirConServiceOrder->desire_time,
            'manPower' => config('order_data.manPower'),
            'vehicle' => config('order_data.vehicle'),
            'estDuration' => config('order_data.estDuration'),
           
        ];
        $response = $this->json('POST', 'api/orders/confirm', $requestBody, $this->headers);
        $response->assertJson($this->successJson(
            null,
            $this->createStatusCode,
            $this->createMsg
        ));


    }

    public function testDoneAirConOrderSuccessfully()
    {
        $this->inProgressAirConServiceOrder = $this->createAirConServiceOrder(config('enums.orderStatus.inProgress'));
        $response = $this->json('GET','api/services/'.config('order_data.serviceCatId').'/orders/'.$this->inProgressAirConServiceOrder->id.'/doneOrder',[], $this->headers);
        $response->assertJson($this->successJson(
            null,
            $this->successStatusCode,
            $this->successMsg
        ));
    }

}
