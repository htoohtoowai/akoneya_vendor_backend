<?php

namespace Tests\Feature\FoodShop;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\Order;

class FoodOrderTest extends TestCase
{
    public function setUp(): void
    {

    }


    public function testGetFoodOrderListSuccessfully()
    {
        $response = $this->json('GET', 'api/food-shops/orders?nextId=0', [], $this->headers);
        $response->assertJson(
            $this->successJson(
                [
                    'data' => [
                            [
                                'id' => 1,
                                'vendorId' => $this->user->id,
                                'serviceCategory' => [
                                    'name' => config('mock_data.electricalSubServiceType.name'),
                                ],
                                'serviceType' => [
                                    'id' => $this->serviceType->id,
                                    'name' => config('mock_data.electricalServiceTypeName'),
                                ],
                                'price' => config('mock_data.price'),
                            ],
                    ],
                    'pagination' => [
                        'nextId' => null,
                    ],
                ],
                $this->successStatusCode,
                $this->successMsg
            )
        );
    }

    // public function testGetFoodOrderDetailSuccessfully()
    // {

    // }

    public function createFoodShopOrder($customer, $vendor, $serviceId)
    {
        return Order::create([
            'order_code' => config('mock_data.electricalOrderCode'),
            'vendor_id' => $vendor->id,
            'customer_id' => $customer->id,
            'service_category_id' => $serviceId,
            'desire_date' => config('mock_data.desireDate'),
            'desire_time' => config('mock_data.desireTime'),
            'desire_time_to' => config('mock_data.desireTimeTo'),
            'order_status' => config('mock_data.orderStatus.inProgress'),
            'order_type' => config('mock_data.orderType'),
            'phone' => config('mock_data.phone'),
            'address' => config('mock_data.address'),
            'zone_id' => config('mock_data.zoneId'),
            'is_individual' => null,
            'township_id' => config('mock_data.townshipId'),
            'address_latitude' => config('mock_data.latitude'),
            'address_longitude' => config('mock_data.longitude'),
            'address_id' => config('mock_data.address_id'),
        ]);
    }

    public function createFoodShopCustomerAddress()
    {
        return Address::create([
            
        ])
    }
}
