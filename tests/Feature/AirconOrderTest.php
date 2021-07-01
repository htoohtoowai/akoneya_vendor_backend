<?php

namespace Tests\Feature;

use App\Models\ClientDeviceToken;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\Order;
use App\Models\Transaction;
use App\Models\OrderVendor;
use App\Models\Service\ServiceCategory;

class AirconOrderTest extends TestCase
{
    public function setUp(): void
    {
        parent::setUp();
        $this->createStatusCode = config('http_status.created');
        $this->createMsg = trans('message.createSuccessMsg');
        $this->serviceCat = $this->createServiceCategory();
    }

    public function createServiceCategory()
    {
        return ServiceCategory::create([
            'name' => config('mock_data.airconServiceName')
        ]);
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

    public function createTransaction($order)
    {
        return Transaction::create([
            'reference_id' => $order->id,
            'service_id' => $order->service_category_id,
            'customer_id' => $order->customer_id,
            'vendor_id' => $order->vendor_id,
            'vendor_user_id' => 1,
            'man_power' => config('mock_data.orderData.manPower'),
            'vehicle' => config('mock_data.orderData.vehicle'),
            'eta' => config('mock_data.orderData.estDuration'),
            'status' => config('enums.orderStatus.inProgress'),
            'desire_time' => '13:00:00',
            'price' => 10000,
        ]);
    }

    public function createAirConServiceOrder($status)
    {
        return Order::create([
            'order_code' => mt_rand(1001, 9999),
            'vendor_id' => $this->vendorInfo->id,
            'customer_id' => 1,
            'service_category_id' => $this->serviceCat->id,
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
            'order_code' => mt_rand(1001, 9999),
            'vendor_id' => $this->vendorInfo->id,
            'customer_id' => $this->customer->id,
            'service_category_id' => config('mock_data.orderData.serviceCatId'),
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

    public function testConfirmAirConOrderSuccessfully()
    {
        $this->pendingAirConServiceOrder = $this->createAirConServiceOrder(config('enums.orderStatus.pending'));
        $this->createOrderVendorsSuccessfully($this->pendingAirConServiceOrder);
        
        $requestBody = [
            'orderId' =>  $this->pendingAirConServiceOrder->id,
            'serviceCategoryId' => $this->pendingAirConServiceOrder->service_category_id,
            'arrivalTime' => $this->pendingAirConServiceOrder->desire_time,
            'manPower' => config('mock_data.orderData.manPower'),
            'vehicle' => config('mock_data.orderData.vehicle'),
            'estDuration' => config('mock_data.orderData.estDuration'),
            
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
        $this->createTransaction($this->inProgressAirConServiceOrder);
        $response = $this->json('GET', 'api/services/'.$this->inProgressAirConServiceOrder->service_category_id.'/orders/'.$this->inProgressAirConServiceOrder->id.'/doneOrder', [], $this->headers);
        $response->assertJson($this->successJson(
            null,
            $this->successStatusCode,
            $this->successMsg
        ));
    }
}
