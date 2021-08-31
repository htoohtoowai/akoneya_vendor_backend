<?php

namespace Tests\Feature\PlumbingService;


use Tests\TestCase;
use App\Models\Order;
use App\Models\OrderVendor;
use App\Models\PlumbingService\PlumbingServiceOrderDetails;
use App\Models\Vendors\VendorAvaliableService;
use App\Models\Building;
use App\Models\Township;
use App\Models\Transaction;
use App\Models\Service\ServiceCategory;
use App\Models\Service\ServiceType;
use App\Models\Service\ServiceArea;
use App\Models\Service\ServicePrice;
use App\Models\Service\SubServiceCategory;

class OrderTest extends TestCase {

    public function setUp(): void
    {
        parent::setUp();
        $this->serviceCategory = $this->createServiceCategory();
        $this->plumbingOrder = $this->createPlumbingOrder(null, $this->serviceCategory->id, config('mock_data.orderStatus.pending'));
        $this->serviceArea = $this->createArea($this->serviceCategory->id, $this->plumbingOrder);
        $this->zones = config('zones.zoneSelections');
        $this->subServiceCategory = $this->createPlumbingSubServiceCategory();
        $this->serviceType = $this->createPlumbingServiceType($this->serviceCategory->id, $this->subServiceCategory->id);
        $this->servicePrice = $this->createServicePrice($this->serviceType->service_category_id, $this->serviceType->id, $this->vendorInfo->id);
        $this->buildingType = $this->createBuildingType();
        $this->plumbingOrderDetail = $this->createPlumbingOrderDetail();
    }

    public function testOrderListSuccessfully()
    {
        $township = Township::where('zone_id', config('mock_data.zoneId'))->first();

        $this->createVendorAvaliableService($this->serviceCategory->id, $this->vendorInfo->id);
        $voucher = $this->createVoucher($this->plumbingOrder->id);

        $response = $this->get('/api/water-and-plumbing/orders', $this->headers);
     
        $response->assertOk();
        $response->assertJson($this->successJson(
            [
                "orders" => [
                    [
                        "id" => $this->plumbingOrder->id,
                        "customer" => $this->customer->name,
                        "zone" => $this->zones[config('mock_data.zoneId')],
                        "township" => [
                            "id"=>  $township->id,
                            "name"=> $township->township_name
                        ],
                        "desireDate"=> config('mock_data.desireDate'),
                        "desireTime"=> config('mock_data.desireTime'),
                        "totalPrice" => $voucher->net_amount,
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

    public function testOrderDetailSuccessfully()
    {
        $township = Township::where('zone_id', config('mock_data.zoneId'))->first();

        $this->createVendorAvaliableService($this->serviceCategory->id, $this->vendorInfo->id);
        $voucher = $this->createVoucher($this->plumbingOrder->id);

        $response = $this->get('/api/water-and-plumbing/orders/'. $this->plumbingOrder->id, $this->headers); 
        $response->assertJson(
            $this->successJson(
                [
                    "id" => $this->plumbingOrder->id,
                    "orderCode" => $this->plumbingOrder->order_code,
                    "customerName" => $this->customer->name,
                    "desireDate" => config('mock_data.desireDate'),
                    "desireTime" => config('mock_data.desireTime'),
                    "priceDiscount" => config('mock_data.point') * config('point.airconservice.price_per_point'),
                    "totalPrice" => $voucher->net_amount,
                    "zone" => $this->zones[config('mock_data.zoneId')],
                    "township" => [
                        "id"=>  $township->id,
                        "name"=> $township->township_name
                    ],
                    "details" => [
                        [
                            "id"    => $this->plumbingOrderDetail->id,
                            "note"  => config('mock_data.note'),
                            "price" => config('mock_data.totalPrice'),
                            "serviceType"   => config('mock_data.plumbingServiceType'),
                            "categoryType"  => config('mock_data.plumbingServiceCategoryName'),
                            "buildingType"  => config('mock_data.buildingType')
                        ]
                    ]
                ],
                $this->successStatusCode,
                $this->successMsg
            )
        );
    }

    public function testConfirmOrderSuccessfully()
    {
        
        $this->createOrderVendorsSuccessfully($this->plumbingOrder);

        $requestBody = [
            'orderId' =>  $this->plumbingOrder->id,
            'serviceCategoryId' => $this->serviceCategory->id,
            'arrivalTime' => $this->plumbingOrder->desire_time,
            'manPower' => config('mock_data.orderData.manPower'),
            'vehicle' => config('mock_data.orderData.vehicle'),
            'estDuration' => config('mock_data.orderData.estDuration'),

        ];
        $response = $this->json('POST', '/api/water-and-plumbing/orders/confirm', $requestBody, $this->headers);
        $response->assertJson($this->successJson(
            null,
            $this->createStatusCode,
            trans('message.createSuccessMsg')
        ));
    }

    public function testAcceptedOrderListSuccessfully()
    {
        $this->inProgressOrder = $this->createPlumbingOrder($this->vendorInfo, $this->serviceCategory->id, config('enums.orderStatus.inProgress'));
        $township = Township::where('zone_id', config('mock_data.zoneId'))->first();
        $voucher = $this->createVoucher($this->inProgressOrder->id);
        $response = $this->get('/api/water-and-plumbing/accepted-orders', $this->headers);
        $response->assertOk();
        $response->assertJson($this->successJson(
            [
                "acceptedOrders" => [
                    [
                        "id" => $this->inProgressOrder->id,
                        "customer" => $this->customer->name,
                        "zone" => $this->zones[config('mock_data.zoneId')],
                        "township" => [
                            "id"=>  $township->id,
                            "name"=> $township->township_name
                        ],
                        "desireDate"=> config('mock_data.desireDate'),
                        "desireTime"=> config('mock_data.desireTime'),
                        "totalPrice" => $voucher->net_amount,
                        "orderStatus"   => config('enums.orderStatus.inProgress')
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
    
    
    public function testAcceptedOrderDetailSuccessfully()
    {
        $this->inProgressOrder = $this->createPlumbingOrder($this->vendorInfo, $this->serviceCategory->id, config('enums.orderStatus.inProgress'));
        $township = Township::where('zone_id', config('mock_data.zoneId'))->first();
        $voucher = $this->createVoucher($this->inProgressOrder->id);
        $response = $this->get('/api/water-and-plumbing/accepted-orders/'. $this->inProgressOrder->id, $this->headers);
        $response->assertOk();
        $response->assertJson($this->successJson(
            [
                "id" => $this->inProgressOrder->id,
                "customer" => [
                    "id"    => $this->customer->id,
                    "name"  => config('mock_data.name'),
                    "phone"  => config('mock_data.phone'),
                    "address"   => config('mock_data.address')
                ],
                "zone" => $this->zones[config('mock_data.zoneId')],
                "township" => [
                    "id"=>  $township->id,
                    "name"=> $township->township_name
                ],
                "details"   => [

                ],              
                "desireDate"=> config('mock_data.desireDate'),
                "desireTime"=> config('mock_data.desireTime'),
                "totalPrice" => $voucher->net_amount,
                "orderStatus"   => config('enums.orderStatus.inProgress')
            ],
            $this->successStatusCode,
            $this->successMsg
        ));
    }

    public function testDoneOrderSuccessfully()
    {
        $this->inProgressOrder = $this->createPlumbingOrder($this->vendorInfo, $this->serviceCategory->id, config('enums.orderStatus.inProgress'));
        $this->createTransaction($this->inProgressOrder);
        $this->createVoucher($this->inProgressOrder);

        $requestBody = [
            'orderId' =>  $this->inProgressOrder->id,
            'discountPercent' => "",
            'discountAmount' => 2000,
            'remark' => config('mock_data.orderData.manPower'),
            'details' => [
                [
                    'serviceTypeId' => $this->serviceType->id,
                    'isFreeText' => true,
                    'description' => "Dosmetic Maintainance",
                    "isFoc" => false,
                    "price" => 500,
                    "qty"   => 5,
                    "discountPercent"   =>  "",
                    "discountAmount"    => 2000
                ]
            ],
        ];

        $response = $this->json('POST', '/api/water-and-plumbing/orders/done', $requestBody, $this->headers);
        $response->assertJson($this->successJson(
            null,
            $this->createStatusCode,
            trans('message.createSuccessMsg')
        ));
    }

    public function createServiceCategory()
    {
        return ServiceCategory::create([
            'id'    => config('enums.serviceCategory.plumbing'),
            'name'  => config('enums.serviceCategory.plumbing')
        ]);
    }

    public function createPlumbingOrder($vendor, $serviceCategoryId, $status)
    {
        return Order::create([
            'order_code' => mt_rand(1001, 9999),
            'vendor_id' => $vendor ? $vendor->id : 0,
            'customer_id' => $this->user->id,
            'service_category_id' => $serviceCategoryId,
            "desire_date" => config('mock_data.desireDate'),
            "desire_time" => config('mock_data.desireTime'),
            "desire_time_to" => config('mock_data.desireTimeTo'),
            "phone" => config('mock_data.phone'),
            "address" => config('mock_data.address'),
            'address_latitude' => config("mock_data.addressLatitude"),
            'address_longitude' => config("mock_data.addressLongitude"),
            'zone_id' => config('mock_data.zoneId'),
            'township_id' => config('mock_data.townshipId'),
            'point' => config('mock_data.point'),
            'order_status' => $status,
            'is_individual' => null,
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

    public function createVendorAvaliableService($serviceCategoryId,$vendorId)
    {
        return VendorAvaliableService::create([
            'service_category_id' => $serviceCategoryId,
            'vendor_id'     => $vendorId,
        ]);
    }

    public function createArea($serviceCategoryId, $order)
    {
        return ServiceArea::create([
            'service_category_id' => $serviceCategoryId,
            'vendor_id' => $this->vendorInfo->id,
            'zone_id' => $order->zone_id,
            'township_id' => $order->township_id,
        ]);
    }

    public function createPlumbingOrderDetail()
    {
        return PlumbingServiceOrderDetails::create([
            'order_id' => $this->plumbingOrder->id,
            'service_type_id' => $this->serviceType->id,
            'sub_service_category_id' => $this->subServiceCategory->id,
            'building_type_id' => $this->buildingType->id,
            'note' => config('mock_data.note'),
            'price' => config('mock_data.totalPrice')
        ]);
    }

    public function createBuildingType()
    {
        return Building::create([
            'name' => config('mock_data.buildingType')
        ]);
    }

    public function createPlumbingSubServiceCategory()
    {
        return SubServiceCategory::create([
            'service_category_id' => $this->serviceCategory->id,
            'name' => config('mock_data.plumbingServiceType'),
            'price_unit' => config('mock_data.plumbingSubServiceType.priceUnit')
        ]);
    }

    public function createPlumbingServiceType($serviceId, $subServiceCatId)
    {
        return ServiceType::create([
            'service_category_id' => $serviceId,
            'service_name' => config('mock_data.plumbingServiceCategoryName'),
            'sub_service_category_id' => $subServiceCatId
        ]);
    }
    
    public function createServicePrice($serviceCatId, $serviceTypeId, $vendorId)
    {
        return ServicePrice::create([
            'service_category_id' => $serviceCatId,
            'service_type_id' => $serviceTypeId,
            'vendor_id' => $vendorId,
            'price' => config('mock_data.plumbingServicePrice'),
        ]);
    }

    public function createTransaction($order)
    {
        return Transaction::create([
            'reference_id' => $order->id,
            'service_id' => $order->service_category_id,
            'customer_id' => $order->customer_id,
            'vendor_id' => $order->vendor_id,
            'vendor_user_id' => $this->user->id,
            'man_power' => config('mock_data.orderData.manPower'),
            'vehicle' => config('mock_data.orderData.vehicle'),
            'eta' => config('mock_data.orderData.eta'),
            'status' => config('enums.orderStatus.inProgress'),
            'desire_time' => config('mock_data.desireTime'),
        ]);
    }
}