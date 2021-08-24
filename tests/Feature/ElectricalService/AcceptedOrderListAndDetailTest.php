<?php

namespace Tests\Feature\ElectricalService;

use App\Models\Address;
use App\Models\Order;
use App\Models\Service\ServiceType;
use App\Models\RealEstate\BuildingType;
use App\Models\Service\ServiceCategory;
use App\Models\Service\SubServiceCategory;
use App\Models\Vendors\VendorAvaliableService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;


class AcceptedOrderListAndDetailTest extends TestCase
{
    /**
     * A basic feature test example.
     *
     * @return void
     */
    public function setUp(): void
    {
        parent::setUp();
        $this->buildingType = $this->createBuildingType();
        $this->serviceCategory = $this->createElectricalServiceCategory();
        $this->vendorType = config('enums.vendorType.freelancer');
        $this->subServiceCategory = $this->createSubServicCat($this->serviceCategory->id,$this->vendorType);
        $this->electricServiceType = $this->createElectricServiceType($this->serviceCategory->id,"Breaker",$this->subServiceCategory->id);
        $this->orderAddress = $this->createOrderAddress($this->customer);
        $this->mockCustomerId = $this->customer->id;
    }

    public function testAcceptedOrderListSuccess()
    {
        $order = $this->createElectricalServiceOrder($this->customer, $this->vendorInfo, $this->electricServiceType->id , config('enums.orderStatus.inProgress'),$this->orderAddress->id);
        $voucher = $this->createVoucher($order->id);
        $headers = ['Accept' => 'application/json','Authorization' => `Bearer $this->token`];
        $this->createVendorAvailableService($this->vendorInfo->id , $this->serviceCategory->id);

        $response = $this->get("/api/v1.0/electrical-services/accepted-orders?customer=&orderStatus=1",$headers);
        $response->assertOk();
        $response->assertJson($this->successJson(
            [
                "acceptedOrders" => [
                    [
                        "id" => config('mock_data.orderData.orderId'),
                        "customer_id" => $this->mockCustomerId,
                        "order_status" => config('enums.orderStatus.inProgress'),
                        "desire_date" => config('mock_data.desireDate'),
                        "desire_time" => config('mock_data.desireTime'),
                        "zone_id" => config('mock_data.zoneId'),
                        "township_id" => config('mock_data.townshipId'),
                        "total_price" => $voucher->net_amount,
                        "name" => config('mock_data.name')
                    ]
                ],
                "pagination" => [
                    "nextId" => null
                ]
            ],
            $this->successStatusCode,
            $this->successMsg
        ));
    }

    public function createSubServicCat($serviceCatId,$vendorType){
        return SubServiceCategory::create([
            'name' => "Domestic",
            'service_category_id' => $serviceCatId,
            'is_individual' => $vendorType,
            'price_unit' => 'hr',
        ]);
    }

    public function createBuildingType()
    {
        return BuildingType::create([
            'name' => config('mock_data.buildingTypeName'),
        ]);
    }


    private function createElectricServiceType($serviceCatId,$serviceName,$subServiceCatId) {
        return ServiceType::create([
            'service_category_id' => $serviceCatId,
            'service_name' => $serviceName,
            'sub_service_category_id' => $subServiceCatId,
            'item_type' => config('mock_data.electricalItemType'),
            'publish_status' => config('mock_data.enablePublishStatus'),
        ]);
    }

    public function createElectricalServiceOrder($customer, $vendor, $serviceId, $status,$addressId)
    {
        return Order::create([
            'order_code' => mt_rand(1001, 9999),
            'vendor_id' => $vendor !== null ? $vendor->id : 1,
            'customer_id' => $customer->id,
            'service_category_id' => $serviceId,
            'sub_service_category_id'   => 1,
            'desire_date' => config('mock_data.desireDate'),
            'desire_time' => config('mock_data.desireTime'),
            'order_status' => $status,
            'address_id' => $addressId,
            'phone' =>  config('mock_data.phone'),
            'address' =>  config('mock_data.address'),
            'zone_id' => config('mock_data.zoneId'),
            'township_id' => config('mock_data.townshipId'),
            'point' => 200,
            'total_price' => config('mock_data.totalPrice'),
            'address_latitude'  => config('mock_data.latitude'),
            'address_longitude' => config('mock_data.longitude'),
        ]);
    }

    public function createOrderAddress($customer)
    {
        return Address::create([
            "name" => config('mock_data.address'),
            "customer_id" => $customer->id,
            "phone" => config('mock_data.phone'),
            "address" => config('mock_data.address'),
            'zone_id' => config('mock_data.zoneId'),
            'township_id' => config('mock_data.townshipId'),
            'lat'  => config('mock_data.latitude'),
            'long' => config('mock_data.longitude'),
        ]);
    }

    public function createElectricalServiceCategory()
    {
        return ServiceCategory::create(['name' => config('mock_data.electricalServiceName')]);
    }

    public function createVendorAvailableService($vendorId, $serviceCategoryId)
    {
        VendorAvaliableService::create([
            'vendor_id' => $vendorId,
            'service_category_id' => $serviceCategoryId
        ]);
    }
}
