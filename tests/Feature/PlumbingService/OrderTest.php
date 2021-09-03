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
        $this->plumbingOrderDetail = $this->createPlumbingOrderDetail($this->plumbingOrder->id, $this->serviceType->id, $this->subServiceCategory->id, $this->buildingType->id);
    }

    public function testOrderListSuccessfully()
    {
        $this->createVendorAvaliableService($this->serviceCategory->id, $this->vendorInfo->id);
        $voucher = $this->createVoucher($this->plumbingOrder->id);

        $response = $this->get('/api/water-and-plumbing/orders', $this->headers);
     
        $response->assertOk();
        $response->assertJson($this->successJson(
            [
                "orders" => [
                    [
                        "id" => $this->plumbingOrder->id,
                        "customer" => config('mock_data.name'),
                        "zone" => $this->zones[config('mock_data.zoneId')],
                        'township' => [
                            'id' => config('mock_data.townshipId'),
                            'name' => config('mock_data.townshipName'),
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
        $this->createVendorAvaliableService($this->serviceCategory->id, $this->vendorInfo->id);
        $voucher = $this->createVoucher($this->plumbingOrder->id);

        $response = $this->get('/api/water-and-plumbing/orders/'. $this->plumbingOrder->id, $this->headers); 
        $response->assertJson(
            $this->successJson(
                [
                    "id" => $this->plumbingOrder->id,
                    "orderCode" => $this->plumbingOrder->order_code,
                    "customerName" => config('mock_data.name'),
                    "desireDate" => config('mock_data.desireDate'),
                    "desireTime" => config('mock_data.desireTime'),
                    "priceDiscount" => config('mock_data.point') * config('point.plumbingService.price_per_point'),
                    "totalPrice" => $voucher->net_amount,
                    "zone" => $this->zones[config('mock_data.zoneId')],
                    "township" => [
                        "id"=>  config('mock_data.townshipId'),
                        "name"=> config('mock_data.townshipName'),
                    ],
                    "details" => [
                        [
                            "id"    => $this->plumbingOrderDetail->id,
                            "note"  => config('mock_data.note'),
                            "price" => config('mock_data.totalPrice'),
                            "serviceType"   => config('mock_data.plumbingServiceType'),
                            "categoryType"  => config('mock_data.plumbingSubServiceCategory'),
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
            'estDuration' => config('mock_data.estDuration'),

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
        $voucher = $this->createVoucher($this->inProgressOrder->id);
        $response = $this->get('/api/water-and-plumbing/accepted-orders', $this->headers);
        $response->assertOk();
        $response->assertJson($this->successJson(
            [
                "acceptedOrders" => [
                    [
                        "id" => $this->inProgressOrder->id,
                        "customer" => config('mock_data.name'),
                        "zone" => $this->zones[config('mock_data.zoneId')],
                        "township" => [
                            "id"=>  config('mock_data.townshipId'),
                            "name"=> config('mock_data.townshipName'),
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
        $this->plumbingOrderDetail = $this->createPlumbingOrderDetail($this->inProgressOrder->id, $this->serviceType->id, $this->subServiceCategory->id, $this->buildingType->id);
        $this->createTransaction($this->inProgressOrder);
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
                    "id"=>  config('mock_data.townshipId'),
                    "name"=> config('mock_data.townshipName'),
                ],
                "details" => [
                    [
                        "id"    => $this->plumbingOrderDetail->id,
                        "note"  => config('mock_data.note'),
                        "price" => config('mock_data.totalPrice'),
                        "serviceTypeId"   => $this->serviceType->id,
                        "serviceType"   => config('mock_data.plumbingServiceType'),
                        "subServiceCategoryId"  => $this->subServiceCategory->id,
                        "subServiceCategory"  => config('mock_data.plumbingSubServiceCategory'),
                        "buildingType"  => config('mock_data.buildingType')
                    ]
                ],
                "point" => config('mock_data.point'),           
                "pricePerPoint" => config('point.plumbingService.price_per_point'),     
                "desireDate"=> config('mock_data.desireDate'),
                "desireTime"=> config('mock_data.desireTime'),
                "priceDiscount" => config('mock_data.point') * config('point.plumbingService.price_per_point'),
                "totalPrice" => $voucher->net_amount,
                "orderCode"     => $this->inProgressOrder->order_code,
                "orderStatus"   => config('enums.orderStatus.inProgress'),
                "lat" => config("mock_data.addressLatitude"),
                "long" => config("mock_data.addressLongitude"),
                'orderConfirmationInfo' => [
                    'arrivalTime' => config('mock_data.eta'),
                    'manPower' => config('mock_data.manPower'),
                    'vehicle' => config('mock_data.vehicle'),
                    'estDuration' => config('mock_data.estDuration'),
                ],
                'vouchers' => [
                    [
                        'id' => $voucher->id,
                        'code' => config('mock_data.voucherInfo.voucherCode'),
                        'totalPrice' => config('mock_data.voucherInfo.totalPrice'),
                        'discountPercent' => config('mock_data.voucherInfo.discountPercent'),
                        'discountAmount' => config('mock_data.voucherInfo.discountAmount'),
                        'netAmount' => config('mock_data.voucherInfo.netAmount'),
                        'status' => config('mock_data.voucherInfo.activeStatus'),
                        'date' => date('Y-m-d H:i:s', strtotime($voucher->date)),
                        'remark' => config('mock_data.remark'),
                        'sign' => $voucher->sign,
                    ],
                ],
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
            'discountPercent' => config('mock_data.voucher_info.discountPercent'),
            'discountAmount' => config('mock_data.voucher_info.discountAmount'),
            'remark' => config('mock_data.voucher_info.manPower'),
            "sign" => null,
            'details' => [
                [
                    'serviceTypeId' => $this->serviceType->id,
                    'isFreeText' => true,
                    'description' => "Dosmetic Maintainance",
                    "isFoc" => false,
                    "price" => config('mock_data.plumbingServicePrice'),
                    "discountPercent"   =>  config('mock_data.voucher_info.discountPercent'),
                    "discountAmount"    => config('mock_data.voucher_info.discountAmount')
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
            'name' => config('mock_data.plumbingSubServiceCategory'),
            'price_unit' => config('mock_data.plumbingSubServiceType.priceUnit')
        ]);
    }

    public function createPlumbingServiceType($serviceId, $subServiceCatId)
    {
        return ServiceType::create([
            'service_category_id' => $serviceId,
            'service_name' => config('mock_data.plumbingServiceType'),
            'sub_service_category_id' => $subServiceCatId
        ]);
    }

    public function createPlumbingOrderDetail($orderId, $serviceTypeId, $subCategoryId, $buildingTypeId)
    {
        return PlumbingServiceOrderDetails::create([
            'order_id' => $orderId,
            'service_type_id' => $serviceTypeId,
            'sub_service_category_id' => $subCategoryId,
            'building_type_id' => $buildingTypeId,
            'note' => config('mock_data.note'),
            'price' => config('mock_data.totalPrice')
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
            'eta' => config('mock_data.eta'),
            'status' => config('enums.orderStatus.inProgress'),
            'desire_time' => config('mock_data.estDuration'),
        ]);
    }
}