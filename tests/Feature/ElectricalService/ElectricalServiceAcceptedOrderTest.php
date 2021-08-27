<?php

namespace Tests\Feature\ElectricalService;

use App\Models\ElectricalService\ElectricalServiceCategory;
use App\Models\ElectricalService\ElectricalServiceOrderDetails;
use App\Models\Township;
use App\Models\Order;
use App\Models\Service\ServiceCategory;
use App\Models\Service\ServiceType;
use App\Models\Service\SubServiceCategory;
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
        $this->voucher = $this->createVoucher(config('mock_data.orderData.orderId'));
        $this->serviceCat = $this->createServiceCategory();
        $this->electricSubServiceCat = $this->createElectricSubServiceCat( $this->serviceCat);
        $this->electricServiceType = $this->createElectricServiceType( $this->serviceCat->id,config('mock_data.electricalServiceTypeName'),$this->electricSubServiceCat->id);
        $this->electricServiceCategory = $this->createElectricServiceCategory(config('mock_data.serviceCategoryElectronic'));
        $this->createVendorAvailableService($this->vendorInfo->id,  $this->serviceCat->id );
        $this->createdTownship = Township::where('zone_id', config('mock_data.zoneId'))->first();
        $this->electricOrder = $this->createElectricalServiceOrder($this->customer, $this->vendorInfo,  $this->serviceCat->id);
        $this->electricOrderDetail = $this->createElectricServiceOrderDetail( $this->electricOrder->id, $this->electricServiceType->id,$this->electricSubServiceCat->id);
    }

    public function testGetAcceptedOrderListSuccessfully()
    {
        $response = $this->get('api/electrical-services/accepted-orders', $this->headers);
        $response->assertOk();
        $response->assertJson($this->successJson(
            [
                "acceptedOrders" => [
                    [
                        "id" => $this->electricOrder->id,
                        "customer" => $this->customer->name,
                        "zone" => $this->zones[config('mock_data.zoneId')],
                        "township" => [
                            "id"=>  $this->createdTownship->id,
                            "name"=> $this->createdTownship->township_name
                        ],
                        "desireDate"=> config('mock_data.desireDate'),
                        "desireTime"=> config('mock_data.desireTime'),
                        "totalPrice" => $this->voucher->net_amount,
                        "orderStatus" => config('mock_data.orderStatus.inProgress')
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

    public function testGetAcceptedOrderListWithoutData()
    {
        $response = $this->get('api/electrical-services/accepted-orders', $this->headers);
        $response->assertOk();
        $response->assertJson($this->successJson(
            [
                "acceptedOrders" => [],
                "pagination" => [
                    "nextId" => null
                ]
            ],
            $this->successStatusCode,
            $this->successMsg
        ));
    }

    public function testAcceptedOrderDetailNotFound()
    {
        $response = $this->get("api/electrical-services/accepted-orders/".rand(10,100), $this->headers);
        $response->assertStatus($this->badRequestStatusCode);
        $response->assertJson($this->failedJsonForValidation());
    }

    public function testGetAcceptedOrderDetailSuccessfully()
    {
        $response = $this->get('api/electrical-services/accepted-orders/'.$this->electricOrder->id, $this->headers);
        $response->assertOk();
        $response->assertJson($this->successJson(
            [
                "id" => $this->electricOrder->id,
                "customer" => [
                    'id' => $this->customer->id,
                    'name' => $this->customer->name,
                    'phone' => config('mock_data.phone'),
                    'address' => config('mock_data.address'),
                ],
                "zone" => $this->zones[config('mock_data.zoneId')],
                "township" => [
                    "id"=>  $this->createdTownship->id,
                    "name"=> $this->createdTownship->township_name
                ],
                'details' => [
                    [
                        'id' => $this->electricOrderDetail->id,
                        'note' => null,
                        'quantity' => config('mock_data.quantity'),
                        'price' => config('mock_data.electronicServicePrice'),
                        'serviceType' => [
                            'id' => $this->electricSubServiceCat->id,
                            'name' => $this->electricSubServiceCat->name
                        ],
                        'itemType' => [
                            'id' => $this->electricServiceType->id,
                            'name' => $this->electricServiceType->service_name
                        ],
                        "categoryType" => $this->electricServiceCategory->name,
                        "buildingType" => $this->buildingType->name
                    ],
                ],
                "point" => config('mock_data.point'),
                "pricePerPoint" => config('point.houseKeepingService.price_per_point'),
                "desireDate"=> config('mock_data.desireDate'),
                "desireTime"=> config('mock_data.desireTime'),
                "priceDiscount" => 0,
                "totalPrice" => $this->voucher->net_amount,
                "orderCode" => config('mock_data.electricalOrderCode'),
                "orderStatus" => config('mock_data.orderStatus.inProgress'),
                "lat" => config('mock_data.latitude'),
                "long" =>  config('mock_data.longitude'),
                "orderConfirmationInfo" => [
                    "arrivalTime" => null,
                    "manPower" => null,
                    "vehicle" => null,
                    "estDuration" => null
                ],
                "vouchers"=>[
                    [
                        "id" =>  $this->voucher->id,
                        "code" => $this->voucher->voucher_code,
                        "totalPrice" =>  $this->voucher->total_price,
                        "discountPercent" =>  $this->voucher->discount_percent,
                        "discountAmount" =>  $this->voucher->discount_amount,
                        "netAmount" =>  $this->voucher->net_amount,
                        "status"  =>  $this->voucher->status,
                        "date" => date('Y-m-d H:i:s', strtotime($this->voucher->date)),
                        "remark" => $this->voucher->remark,
                        "sign" => $this->voucher->sign
                    ]
                ]
            ],
            $this->successStatusCode,
            $this->successMsg
        ));
    }

    public function createServiceCategory()
    {
        return ServiceCategory::create([
            'id' => 4,
            'name' =>config('mock_data.electricalServiceName')
        ]);
    }

    public function createElectricSubServiceCat($serviceCat){
        return SubServiceCategory::create([
            'name' => config('mock_data.electricalSubServiceCategory.name'),
            'service_category_id' => $serviceCat->id,
            'price_unit' => config('mock_data.electricalSubServiceCategory.priceUnit'),
            'is_individual' => null
        ]);
    }

    public function createElectricServiceCategory($name){
        return ElectricalServiceCategory::create([
             'name' => $name
        ]);
     }
 
    public function createElectricServiceType($serviceCatId, $serviceName,$subServiceCatId) {
        return ServiceType::create([
            'service_category_id' => $serviceCatId,
            'service_name' => $serviceName,
            'sub_service_category_id' => $subServiceCatId,
            'item_type' => 2,
            'publish_status' => config('mock_data.enablePublishStatus'),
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
            'is_individual'=> null,
            'township_id' => config('mock_data.townshipId'),
            'address_latitude' => config('mock_data.latitude'),
            'address_longitude' => config('mock_data.longitude')
        ]);
    }

    public function createElectricServiceOrderDetail($orderId, $serviceTypeId, $subServiceCatId){
        return ElectricalServiceOrderDetails::create([
            'order_id' => $orderId,
            'service_type_id' => $serviceTypeId,
            'sub_service_category_id' => $subServiceCatId,
            'building_type_id' => $this->buildingType->id,
            'electrical_service_category_id' => $this->electricServiceCategory->id,
            'quantity' => config('mock_data.quantity'),
            'price' => config('mock_data.electronicServicePrice'),
            'total_price' => config('mock_data.electronicServicePrice') * config('mock_data.quantity'),
        ]);
    }

}
