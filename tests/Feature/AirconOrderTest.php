<?php

namespace Tests\Feature;

use App\Models\ClientDeviceToken;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\Order;
use App\User;
use App\Models\Transaction;
use App\Models\OrderVendor;
use App\Models\Township;
use App\Models\Service\ServiceCategory;
use App\Models\Service\ServiceType;
use App\Models\Service\ServiceArea;
use App\Models\Aircon\AirconPower;
use App\Models\Aircon\AirconType;
use App\Models\Aircon\AirconOrderDetail;
use App\Models\Vendors\VendorAvaliableService;
use App\Models\Quotation;

class AirconOrderTest extends TestCase
{
    public function setUp(): void
    {
        parent::setUp();
        $this->createStatusCode = config('http_status.created');
        $this->createMsg = trans('message.createSuccessMsg');
        $this->zones = config('zones.zoneSelections');
    }


    public function testConfirmAirConOrderSuccessfully()
    {
        $ariconServiceId = $this->createAirconServiceCategory()->id;
        $this->pendingAirConServiceOrder = $this->createAirConServiceOrder($this->customer, $this->vendorInfo, $ariconServiceId, config('enums.orderStatus.pending'));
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
        $ariconServiceId = $this->createAirconServiceCategory()->id;
        $this->inProgressAirConServiceOrder = $this->createAirConServiceOrder($this->customer, $this->vendorInfo, $ariconServiceId, config('enums.orderStatus.inProgress'));
        $this->createTransaction($this->inProgressAirConServiceOrder);
        $response = $this->json('GET', 'api/services/' . $this->inProgressAirConServiceOrder->service_category_id . '/orders/' . $this->inProgressAirConServiceOrder->id . '/doneOrder', [], $this->headers);
        $response->assertJson($this->successJson(
            null,
            $this->successStatusCode,
            $this->successMsg
        ));
    }

    public function testGetAirconOrderListSuccessfully()
    {
        User::where('id', $this->user->id)->update([
            'vendor_id' => 0,
        ]);
        $ariconServiceId = $this->createAirconServiceCategory()->id;
        
        $airconOrder = $this->createAirConServiceOrder($this->customer, null, $ariconServiceId, config('enums.orderStatus.pending'));

        $township = Township::where('zone_id', config('mock_data.zoneId'))->first();

        $headers = ['Accept' => 'application/json','Authorization' => "Bearer $this->token"];

        $this->createVendorAvaliableService($ariconServiceId, $airconOrder);

        $voucher = $this->createVoucher($airconOrder->id);

        $this->createArea($ariconServiceId, $airconOrder);
        
        $this->createOrderVendorsSuccessfully($airconOrder);
        $response = $this->get('api/airConServices/orders/?nextId=0', $headers);
        $response->assertOk();
        $response->assertJson($this->successJson(
            [
                "orders" => [
                    [
                        "id" => $airconOrder->id,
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

    public function testGetAirconOrderDetailsSuccessfully()
    {
        $ariconServiceId = $this->createAirconServiceCategory()->id;

        $airconOrder = $this->createAirConServiceOrder($this->customer, $this->vendorInfo, $ariconServiceId, config('enums.orderStatus.pending'));

        $serviceType = $this->createAirconServiceType($ariconServiceId);

        $airconOrderDetails = $this->createAirconOrderDetails($airconOrder, $serviceType);
        $township = Township::where('zone_id', config('mock_data.zoneId'))->first();
       
        $this->createTransaction($airconOrder);

        $this->createArea($ariconServiceId, $airconOrder);

        $quotation = $this->createQuotation($airconOrder->id, $this->vendorInfo->id);
        $response = $this->get('api/airconServices/orders/' . $airconOrder->id, $this->headers);
        $response->assertOk();
        $response->assertJson($this->successJson(
            [
                "id" => $airconOrder->id,
                "orderCode" => config('mock_data.orderCode'),
                "customerName" => config('mock_data.name'),
                "desireDate" => config('mock_data.desireDate'),
                "desireTime" => config('mock_data.desireTime'),
                "priceDiscount" => config('mock_data.point') * config('point.airconservice.price_per_point'),
                "totalPrice" =>  config('mock_data.totalPrice'),
                "zone" => $this->zones[config('mock_data.zoneId')],
                "township" => [
                    "id" =>  $township->id,
                    "name" => $township->township_name
                ],
                "details" => [
                    [
                        "id" =>  $airconOrderDetails->id,
                        'note' => config('mock_data.note'),
                        'quantity' => config('mock_data.quantity'),
                        'price' => config('mock_data.price'),
                        "airConType" => config('mock_data.airconType'),
                        "airConTypeUrl"=> null,
                        "airConPower" => config('mock_data.airconPower'),
                        "airConPowerUrl"=> null,
                        "serviceType" => config('mock_data.airConserviceType')
                    ],
                ],
                "quotations"=>[
                    [
                        'id'=>$quotation->id,
                        'code'=> config('mock_data.quotation.code')
                    ]
                    
                ],
            ],
            $this->successStatusCode,
            $this->successMsg
        ));
    }

    public function createAirconOrderDetails($order, $serviceType)
    {
        $airconType = AirconType::create([
            'name' => config('mock_data.airconType')
        ]);
        $airconPower = AirconPower::create([
            'name' => config('mock_data.airconPower')
        ]);
        return AirconOrderDetail::create([
            'order_id' => $order->id,
            'service_type_id' => $serviceType->id,
            'aircon_type_id' => $airconType->id,
            'aircon_power_id' => $airconPower->id,
            'note' => config('mock_data.note'),
            'quantity' => config('mock_data.quantity'),
            'price' => config('mock_data.price'),
            'total_price' => config('mock_data.totalPrice')
        ]);
    }

    public function createArea($ariconServiceId, $order)
    {
        return ServiceArea::create([
            'service_category_id' => $ariconServiceId,
            'vendor_id' => $order->vendor_id,
            'zone_id' => $order->zone_id,
            'township_id' => $order->township_id,
        ]);
    }

    public function createVendorAvaliableService($ariconServiceId, $order)
    {
        return VendorAvaliableService::create([
            'service_category_id' => $ariconServiceId,
            'vendor_id'     => $order->vendor_id,
        ]);
    }

    public function createAirconServiceCategory()
    {
        return ServiceCategory::create([
            'name' => config('mock_data.airconServiceName')
        ]);
    }

    public function createAirconServiceType($serviceId)
    {
        return ServiceType::create([
            'service_category_id' => $serviceId,
            'service_name' => config('mock_data.airConserviceType'),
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
            'vendor_user_id' => $this->user->id,
            'man_power' => config('mock_data.orderData.manPower'),
            'vehicle' => config('mock_data.orderData.vehicle'),
            'eta' => config('mock_data.orderData.eta'),
            'status' => config('enums.orderStatus.inProgress'),
            'desire_time' => config('mock_data.desireTime'),
        ]);
    }

    public function createAirConServiceOrder($customer, $vendor, $serviceId, $status)
    {
        return Order::create([
            'order_code' => config('mock_data.orderCode'),
            'vendor_id' => $vendor ? $vendor->id : 0,
            'customer_id' => $customer->id,
            'service_category_id' => $serviceId,
            'sub_service_category_id'   => 1,
            'desire_date' => config('mock_data.desireDate'),
            'desire_time' => config('mock_data.desireTime'),
            'order_status' => $status,
            'phone' =>  config('mock_data.phone'),
            'address' =>  config('mock_data.address'),
            'zone_id' => config('mock_data.zoneId'),
            'township_id' => config('mock_data.townshipId'),
            'point' => config('mock_data.point'),
            'total_price' => config('mock_data.totalPrice'),
            'address_latitude'  => config('mock_data.latitude'),
            'address_longitude' => config('mock_data.longitude'),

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
            'point' => config('mock_data.point'),
            'order_status' => 0,
            'address_latitude'  => 33333.56,
            'address_longitude' => 33333.454,

        ]);
    }

    public function createQuotation($orderId, $vendorId)
    {
        return Quotation::create([
            'vendor_id' => $vendorId,
            'order_id' => $orderId,
            'total' => config('mock_data.voucherInfo.totalPrice'),
            'discount' => config('mock_data.voucherInfo.discountPercent'),
            'net_amount' => config('mock_data.voucherInfo.netAmount'),
            'status' => config('enums.quotation.createdByVendor'),
            'remark' => config('mock_data.remark'),
            'quotation_code' => config('mock_data.quotation.code'),
            'cover_letter' => config('mock_data.quotation.coverLetter'),
        ]);
    }
}
