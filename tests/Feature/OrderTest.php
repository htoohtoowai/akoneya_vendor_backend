<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\Order;

class OrderTest extends TestCase
{
    public function setUp(): void
    {
        parent::setUp();
        $this->createAirConServiceOrder = $this->testCreateAirConServiceOrderSuccessfully();
    }

    public function testCreateAirConServiceOrderSuccessfully()
    {
        return Order::create([
            'order_code' => mt_rand(1001,9999),
            'vendor_id' => $this->voucher->id,
            'customer_id' => 1,
            'service_category_id' => ('order_data.serviceCatId'),
            'sub_service_category_id'   => 1,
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

}
