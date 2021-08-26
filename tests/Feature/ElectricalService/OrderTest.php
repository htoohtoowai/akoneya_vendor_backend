<?php

namespace Tests\Feature\ElectricalService;

use Tests\TestCase;
use App\Models\Order;
use App\Models\ElectricalService\ElectricalServiceOrderDetails;
use App\Models\Address;
use App\Models\Service\SubServiceCategory;
use App\Models\Service\ServiceType;
use App\Models\Building;
use App\Models\Transaction;

class OrderTest extends TestCase {

    public function setUp(): void
    {
        parent::setUp();
        $this->serviceCategories = $this->createServiceCategory();
        $this->serviceCatId = config("enums.serviceCategory.electrical");
        $this->order = $this->createOrder($this->serviceCatId, 0);
        $this->acceptedOrder = $this->createOrder($this->serviceCatId, $this->vendorInfo->id);
        $this->building = $this->createBuildingType();
        $this->subServiceCat = $this->createSubServiceCategory($this->serviceCatId);
        $this->serviceType = $this->createServiceType($this->serviceCatId, config('mock_data.electricalOrderData.serviceType'));
        $this->orderDetails = $this->createOrderDetails();
        $this->transaction = $this->createTransaction($this->acceptedOrder->id, $this->serviceCatId, $this->customer->id, $this->vendorInfo->id, $this->user->id);
    }
    
    public function createOrder($serviceCatId, $vendorId)
    {
        return Order::create([
            'order_code' => $vendorId == 0 ? config('mock_data.orderCode') : config('mock_data.electricalOrderData.orderCode'),
            'vendor_id' => $vendorId,
            'customer_id' => $this->user->id,
            'service_category_id' => $serviceCatId,
            'desire_date' => config('mock_data.desireDate'),
            'desire_time' => config('mock_data.desireTime'),
            'order_status' => $vendorId == 0 ? config('enums.orderStatus.pending') : config('enums.orderStatus.inProgress'),
            'phone' => config('mock_data.phone'),
            'address' => config('mock_data.address'),
            'zone_id' => config('mock_data.zoneId'),
            'township_id' => config('mock_data.townshipId'),
            'point' => config('mock_data.point'),
            'reward_point' => config('mock_data.point'),
            'total_price' => config('mock_data.electricalOrderData.price') * config('mock_data.electricalOrderData.quantity'),
            'address_latitude' => config('mock_data.latitude'),
            'address_longitude' => config('mock_data.longitude'),
        ]);
    }

    public function createServiceType($serviceCatId, $serviceName)
    {
        return ServiceType::create([
            'service_category_id' => $serviceCatId,
            'service_name' => $serviceName,
            'sub_service_category_id' => $this->subServiceCat->id,
            'item_type' => config('mock_data.itemType'),
            'publish_status' => config('mock_data.enablePublishStatus'),
        ]);
    }

    public function createSubServiceCategory($serviceCatId)
    {
        return SubServiceCategory::create([
            'name' => config('mock_data.electricalOrderData.subServiceCategory'),
            'service_category_id' => $serviceCatId,
            'price_unit' => config('mock_data.electricalOrderData.priceUnit'),
        ]);
    }

    public function createBuildingType()
    {
        return Building::create([
            'name' => config('mock_data.electricalOrderData.building')
        ]);
    }

    public function createTransaction($orderId, $serviceId, $customerId, $vendorId, $vendorUserId)
    {
        return Transaction::create([
            'reference_id' => $orderId,
            'service_id' => $serviceId,
            'customer_id' => $customerId,
            'vendor_id' => $vendorId,
            'vehicle' => config('mock_data.vehicle'),
            'man_power' => config('mock_data.manPower'),
            'eta' => config('mock_data.eta'),
            'price' => config('mock_data.electricalOrderData.price') * config('mock_data.electricalOrderData.quantity'),
            'point' => config('mock_data.point'),
            'desire_time' => config('mock_data.estDuration'),
            'status' => config('mock_data.orderStatus.inProgress'),
            'vendor_user_id'=>$vendorUserId
        ]);
    }

    public function createOrderDetails()
    {
        return ElectricalServiceOrderDetails::create([
            "order_id" => $this->acceptedOrder->id,
            "service_type_id" => $this->serviceType->id,
            "sub_service_category_id" => $this->subServiceCat->id,
            "quantity" => config('mock_data.electricalOrderData.quantity'),
            "building_type_id" => $this->building->id,
            "electrical_service_category_id" => null,
            "price" => config('mock_data.electricalOrderData.price'),
            "note" => config('mock_data.electricalOrderData.note'),
            "total_price" => config('mock_data.electricalOrderData.price') * config('mock_data.electricalOrderData.quantity'),
        ]);
    }

    public function testElectricalServiceOrderListSuccessfully()
    {
        $this->serviceArea = $this->createServiceArea($this->serviceCatId);
        $this->availableService = $this->createVendorAvailableService($this->vendorInfo->id, $this->serviceCatId);
        $response = $this->json('GET', 'api/electrical-services/orders', [], $this->headers);
        $response->assertOk();
        $response->assertJson($this->successJson(
            [
                'orders' => [
                    [
                        "id" => $this->order->id,
                        "customer" => optional($this->order->customer->personalInfo)->name,
                        "zone" => [
                            "id" => config('mock_data.zoneId'),
                            "name" => config('zones.zoneSelections.'.config('mock_data.zoneId').'.name')
                        ],
                        "township" => [
                            "id" => $this->order->township_id,
                            "name" => config('mock_data.townshipName')
                        ],
                        "desireDate" => config('mock_data.desireDate'),
                        "desireTime" => config('mock_data.desireTime'),
                        "totalPrice" => config('mock_data.electricalOrderData.price') * config('mock_data.electricalOrderData.quantity')
                    ]
                ],
                'pagination' => [
                    'nextId' => null,
                ],
            ],
            $this->successStatusCode,
            $this->successMsg
        ));
    }

    public function testElectricalServiceOrderListFailedWithDifferentServiceCategory()
    {
        $this->createVendorAvailableService($this->vendorInfo->id, config("enums.serviceCategory.foodshop"));
        $response = $this->json('GET', 'api/electrical-services/orders', [], $this->headers);
        $response->assertStatus($response->getStatusCode());

        $response->assertJson([
            "result" => null,
            "statusCode" => $this->badRequestStatusCode,
            "message" =>  trans('message.vendorServicePermission')
        ]);

    }

    public function testElectricalServiceConfirmOrderDetailsSuccessfully()
    {
        $this->serviceArea = $this->createServiceArea($this->serviceCatId);
        $this->availableService = $this->createVendorAvailableService($this->vendorInfo->id, $this->serviceCatId);
        $response = $this->json("GET", "api/electrical-services/accepted-orders/".$this->acceptedOrder->id, [], $this->headers);
        $response->assertOk();
        $response->assertJson(
            $this->successJson(
                [
                    "id" => $this->acceptedOrder->id,
                    "customer" => [
                        "id" => $this->createPersonalInfo->id,
                        "name" => config('mock_data.name'),
                        "phone" => config('mock_data.phone'),
                        "address" => config('mock_data.address')
                    ],
                    "zone" => [
                        "id" => config('mock_data.zoneId'),
                        "name" => config('zones.zoneSelections.'.config('mock_data.zoneId').'.name')
                    ],
                    "township" => [
                        "id" => $this->acceptedOrder->township_id,
                        "name" => config('mock_data.townshipName')
                    ],
                    "details" => [
                        [
                            "id" => $this->orderDetails->id,
                            "note" => config('mock_data.electricalOrderData.note'),
                            "quantity" => config('mock_data.electricalOrderData.quantity'),
                            "price" => config('mock_data.electricalOrderData.price'),
                            "serviceType" => [
                                "id" => $this->subServiceCat->id,
                                "name" => config('mock_data.electricalOrderData.subServiceCategory'),
                            ],
                            "categoryType" => null,
                            "itemType" => [
                                "id" => $this->serviceType->id,
                                "name" =>config('mock_data.electricalOrderData.serviceType'),
                            ],
                            "buildingType" => config('mock_data.electricalOrderData.building')
                        ]
                    ],
                    "point" => config('mock_data.point'),
                    "pricePerPoint" => 10,
                    "desireDate" => config('mock_data.desireDate'),
                    "desireTime" => config('mock_data.desireTime'),
                    "priceDiscount" => 0,
                    "totalPrice" => config('mock_data.electricalOrderData.price') * config('mock_data.electricalOrderData.quantity'),
                    "orderCode" => config('mock_data.electricalOrderData.orderCode'),
                    "orderStatus" => config('enums.orderStatus.inProgress'),
                    "lat" => config('mock_data.latitude'),
                    "long" => config('mock_data.longitude'),
                    "orderConfirmationInfo" => [
                        "arrivalTime" => config('mock_data.eta'),
                        "manPower" => config('mock_data.manPower'),
                        "vehicle" => config('mock_data.vehicle'),
                        "estDuration" => config('mock_data.estDuration')
                    ],
                    "vouchers" => [],
                ],
                $this->successStatusCode,
                $this->successMsg
            )
        );
    }

    public function testElectricalServiceConfirmOrderDetailsFailedWithWrongId()
    {
        $wrongId = 190;
        $this->serviceArea = $this->createServiceArea($this->serviceCatId);
        $this->availableService = $this->createVendorAvailableService($this->vendorInfo->id, $this->serviceCatId);
        $response = $this->json("GET", "api/electrical-services/accepted-orders/".$wrongId, [], $this->headers);
        $response
            ->assertStatus($response->getStatusCode())
            ->assertJson($this->failedJson());
    }

    public function testElectricalServiceCancelOrderSuccessfully()
    {
        $response = $this->json("GET", "api/electrical-services/orders/{$this->acceptedOrder->id}/cancelOrder", [], $this->headers);
        $response
            ->assertOk()
            ->assertJson($this->successJson(null, $this->successStatusCode, $this->successMsg));
    }

    public function testElectricalServiceCancelOrderFailedWithWorngId()
    {
        $wrongId = 112;
        $response = $this->json("GET", "api/electrical-services/orders/{$wrongId}/cancelOrder", [], $this->headers);
        $response
            ->assertStatus($response->getStatusCode())
            ->assertJson($this->failedJson());
    }

    public function testElectricalServiceOrderDoneSuccessfully()
    {
        $this->serviceArea = $this->createServiceArea($this->serviceCatId);
        $this->availableService = $this->createVendorAvailableService($this->vendorInfo->id, $this->serviceCatId);
        $request_body = [
            "orderId" => $this->acceptedOrder->id,
            "discountPercent" => "",
            "discountAmount" => 0,
            "remark" => "",
            "sign" => null,
            "details" => [
                [
                    "serviceTypeId" => $this->serviceType->id,
                    "isFreeText" => true,
                    "description" => "Dosmetic Maintainance",
                    "isFoc" => false,
                    "price" => config('mock_data.electricalOrderData.price'),
                    "qty" => config('mock_data.electricalOrderData.quantity'),
                    "discountPercent" => "",
                    "discountAmount" => 0
                ],
            ]
        ];
        $response = $this->json("POST", "api/electrical-services/orders/done", $request_body, $this->headers);
        $response
            ->assertOk()
            ->assertJson($this->successJson(null, $this->successStatusCode, $this->successMsg));
    }

    public function testElectricalServiceOrderDoneFailedWithWrongId()
    {
        $wrongId = 1234;
        $this->serviceArea = $this->createServiceArea($this->serviceCatId);
        $this->availableService = $this->createVendorAvailableService($this->vendorInfo->id, $this->serviceCatId);
        $request_body = [
            "orderId" => $wrongId,
            "discountPercent" => "",
            "discountAmount" => 0,
            "remark" => "",
            "sign" => null,
            "details" => [
                [
                    "serviceTypeId" => $this->serviceType->id,
                    "isFreeText" => true,
                    "description" => "Dosmetic Maintainance",
                    "isFoc" => false,
                    "price" => config('mock_data.electricalOrderData.price'),
                    "qty" => config('mock_data.electricalOrderData.quantity'),
                    "discountPercent" => "",
                    "discountAmount" => 0
                ],
            ]
        ];
        $response = $this->json("POST", "api/electrical-services/orders/done", $request_body, $this->headers);
        $response
            ->assertStatus($response->getStatusCode())
            ->assertJson([
                "result" => null,
                "statusCode" => $this->badRequestStatusCode,
                "message" =>  trans('message.orderNotFound')
            ]);
    }

}