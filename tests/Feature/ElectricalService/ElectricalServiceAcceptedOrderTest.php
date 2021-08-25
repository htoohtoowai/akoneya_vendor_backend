<?php

namespace Tests\Feature\ElectricalService;

use App\Models\Township;
use App\Models\Order;
use App\Models\Service\ServiceCategory;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class ElectricalServiceAcceptedOrderTest extends TestCase
{
    private $zones;

    public function setUp(): void
    {
        parent::setUp();
        $this->zones = config('zones.zoneSelections');
        $this->electricalServiceId = config('enums.serviceCategory.electrical');
        $this->voucher = $this->createVoucher(config('mock_data.orderData.orderId'));
    }

    public function testGetAcceptedOrderListSuccessfully()
    {
        $this->createVendorAvailableService($this->vendorInfo->id, $this->electricalServiceId );

        $serviceId = $this->createElectricalServiceCategory()->id;

        $order = $this->createElectricalServiceOrder($this->customer, $this->vendorInfo, $serviceId);

        $township = Township::where('zone_id', config('mock_data.zoneId'))->first();
      
        $response = $this->get('api/electrical-services/accepted-orders', $this->headers);

        $response->assertOk();
  
        $response->assertJson($this->successJson(
            [
                // "acceptedOrders" => [
                //     [
                //         "id" => $order->id,
                //         "customer" => $this->customer->name,
                //         "zone" => $this->zones[config('mock_data.zoneId')],
                //         "township" => [
                //             "id"=>  $township->id,
                //             "name"=> $township->township_name
                //         ],
                //         "desireDate"=> config('mock_data.desireDate'),
                //         "desireTime"=> config('mock_data.desireTime'),
                //         "totalPrice" => $this->voucher->net_amount,
                //         "orderStatus" => config('mock_data.orderStatus.inProgress')
                //     ]
                // ],
                // "pagination" => [
                //     "nextId" => null
                // ]
            ],
            $this->successStatusCode,
            $this->successMsg
        ));
    }

    public function createElectricalServiceCategory()
    {
        return ServiceCategory::create([
            'id' => 4,
            'name' =>config('mock_data.electricalServiceName')
        ]);
    }

    public function createElectricalServiceOrder($customer, $vendor, $serviceId)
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
            'phone' => config('mock_data.phone'),
            'address' => config('mock_data.address'),
            'zone_id' => config('mock_data.zoneId'),
            'is_individual'=> config('mock_data.hkfreelancer'),
            'township_id' => config('mock_data.townshipId'),
            'address_latitude' => config('mock_data.latitude'),
            'address_longitude' => config('mock_data.longitude')
        ]);
    }
}
