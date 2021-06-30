<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\Order;
use App\Models\Township;
use App\Models\Transaction;
use App\Models\Service\ServiceType;
use App\Models\Service\ServiceCategory;
use App\Models\Aircon\AirconPower;
use App\Models\Aircon\AirconType;
use App\Models\Aircon\AirconOrderDetail;
use App\Models\HousekeepingService\HousekeepingServiceOrderDetail;

class AcceptedOrderTest extends TestCase
{
    private $zones;

    public function setUp(): void
    {
        parent::setUp();
        $this->zones = config('zones.zoneSelections');
    }

    //Accepted Aircon Order List
    public function testGetAcceptedAirconOrderListSuccessfully()
    {
        $ariconServiceId = $this->createServiceCategory(config('mock_data.airconServiceName'))->id;
        
        $airconOrder = $this->createAirconOrder($this->customer, $this->vendorInfo, $ariconServiceId);

        $township = Township::where('zone_id', config('mock_data.zoneId'))->first();

        $headers = ['Accept' => 'application/json','Authorization' => "Bearer $this->token"];
        
        $response = $this->get('api/services/'.$ariconServiceId.'/acceptedOrders?nextId=0', $headers);

        $response->assertOk();
        $response->assertJson($this->successJson(
            [
                "acceptedOrders" => [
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

    //Accepted Housekeeping Freelancer Order List
    public function testGetAcceptedHousekeepingOrderListSuccessfully()
    {
        $hkServiceId = $this->createServiceCategory(config('mock_data.hkServiceName'))->id;
        
        $hkOrder = $this->createHouseKeepingFreelancerOrder($this->customer, $this->vendorInfo, $hkServiceId);

        $township = Township::where('zone_id', config('mock_data.zoneId'))->first();

        $headers = ['Accept' => 'application/json','Authorization' => "Bearer $this->token"];
        
        $response = $this->get('api/services/'.$hkServiceId.'/acceptedOrders?nextId=0', $headers);
    
        $response->assertOk();
     
        $response->assertJson($this->successJson(
            [
                "acceptedOrders" => [
                    [
                        "id" => $hkOrder->id,
                        "customer" => $this->customer->name,
                        "zone" => $this->zones[config('mock_data.zoneId')],
                        "township" => [
                            "id"=>  $township->id,
                            "name"=> $township->township_name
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

    //Accepted Aircon Order Details
    public function testGetAcceptedAirconOrderDetailsSuccessfully()
    {
        $ariconServiceId = $this->createServiceCategory(config('mock_data.airconServiceName'))->id;
        
        $airconOrder = $this->createAirconOrder($this->customer, $this->vendorInfo, $ariconServiceId);

        $serviceType = $this->createAirconServiceType($ariconServiceId);

        $airconOrderDetails = $this->createAirconOrderDetails($airconOrder, $serviceType);

        $township = Township::where('zone_id', config('mock_data.zoneId'))->first();

        $transaction = $this->createTransaction($airconOrder->id, $ariconServiceId, $this->customer->id, $this->vendorInfo->id, $this->user->id);

        $headers = ['Accept' => 'application/json','Authorization' => "Bearer $this->token"];
        
        $response = $this->get('api/airConServices/acceptedOrders/'.$airconOrder->id, $headers);

        $response->assertOk();
     
        $response->assertJson($this->successJson(
            [
                "id" => $airconOrder->id,
                "customer" => [
                    "id" => $this->customer->id,
                    "name" => $this->customer->name,
                    "phone" => config('mock_data.phone'),
                    "address" => config('mock_data.address')
                ],
                "zone" => $this->zones[config('mock_data.zoneId')],
                "township" => [
                    "id"=>  $township->id,
                    "name"=> $township->township_name
                ],
                "details" => [
                    [
                    "id"=>  $airconOrderDetails->id,
                    'note' => config('mock_data.note'),
                    'quantity' => config('mock_data.quantity'),
                    'price' => config('mock_data.price'),
                    "airConType" => config('mock_data.airconType'),
                    "airConPower" => config('mock_data.airconPower'),
                    "serviceTypeId"=> $serviceType->id,
                    "serviceType"=> config('mock_data.airConserviceType')
                    ]
                ],
                "point"=> config('mock_data.point'),
                "pricePerPoint"=> config('point.airconservice.price_per_point'),
                "desireDate"=> config('mock_data.desireDate'),
                "desireTime"=> config('mock_data.desireTime'),
                "priceDiscount"=> config('mock_data.point') * config('point.airconservice.price_per_point'),
                "totalPrice" => $this->voucher->net_amount,
                "orderCode" => config('mock_data.orderCode'),
                "orderStatus" => config('mock_data.orderStatus.inProgress'),
                "lat" => config('mock_data.latitude'),
                "long" =>  config('mock_data.longitude'),
                "orderConfirmationInfo" => [
                    "arrivalTime"=>  config('mock_data.eta'),
                    "manPower" => config('mock_data.manPower'),
                    "vehicle" => config('mock_data.vehicle'),
                    "estDuration" => config('mock_data.estDuration')
                ],
                "vouchers"=>[]
            ],
            $this->successStatusCode,
            $this->successMsg
        ));
    }
    
    //Accepted Housekeeping Freelancer Order Details
    public function testGetAcceptedHousekeepingFreelancerOrderDetailsSuccessfully()
    {
        $hkServiceId = $this->createHousekeepingServiceCategory(config('mock_data.hkServiceName'))->id;
   
        $serviceType = $this->createHouseKeepingServiceType($hkServiceId);

        $hkOrder = $this->createHouseKeepingFreelancerOrder($this->customer, $this->vendorInfo, $hkServiceId);

        $township = Township::where('zone_id', config('mock_data.zoneId'))->first();

        $hkOrderDetails = $this->createHouseKeepingFreelancerOrderDetails($hkOrder, $serviceType);

        $transaction = $this->createTransaction($hkOrder->id, $hkServiceId, $this->customer->id, $this->vendorInfo->id, $this->user->id);

        $headers = ['Accept' => 'application/json','Authorization' => "Bearer $this->token"];
        
        $response = $this->get('api/housekeepingServices/acceptedOrders/'.$hkOrder->id, $headers);
     
        $response->assertOk();
       
        $response->assertJson($this->successJson(
            [
                "id" => $hkOrder->id,
                "orderCode" => config('mock_data.hkOrderCode'),
                "customerName" => $this->customer->name,
                "desireDate"=> config('mock_data.desireDate'),
                "desireTime"=> config('mock_data.desireTime'),
                "desireTimeTo"=> config('mock_data.desireTimeTo'),
                "phone" => config('mock_data.phone'),
                "address" => config('mock_data.address'),
                "category" => null,
                "serviceName" => config('mock_data.hkServiceType'),
                "duration" => config('mock_data.duration'),
                "squareFeet" => null,
                "eta" => config('mock_data.eta'),
                "point" => config('mock_data.point'),
                "pricePerPoint" => config('point.houseKeepingService.price_per_point'),
                "orderStatus" => config('mock_data.orderStatus.inProgress'),
                "lat" => config('mock_data.latitude'),
                "long" =>  config('mock_data.longitude'),
                "totalPrice" => $this->voucher->net_amount,
                "zone" => $this->zones[config('mock_data.zoneId')],
                "township" => [
                    "id"=>  $township->id,
                    "name"=> $township->township_name
                ],
                "vouchers"=>[]
            ],
            $this->successStatusCode,
            $this->successMsg
        ));
    }

    //Accepted Housekeeping Company Order Details
    public function testGetAcceptedHousekeepingCompanyOrderDetailsSuccessfully()
    {
        $hkServiceId = $this->createHousekeepingServiceCategory(config('mock_data.hkServiceName'))->id;

        $serviceType = $this->createHouseKeepingServiceType($hkServiceId);

        $hkSubserviceId = $this->createHKCompanySubServiceCategory->id;

        $township = Township::where('zone_id', config('mock_data.zoneId'))->first();

        $hkOrder = $this->createHouseKeepingCompanyOrder($this->customer, $this->vendorInfo, $hkServiceId, $hkSubserviceId);

        $hkOrderDetails = $this->createHouseKeepingCompanyOrderDetails($hkOrder, $serviceType);

        $transaction = $this->createTransaction($hkOrder->id, $hkServiceId, $this->customer->id, $this->vendorInfo->id, $this->user->id);

        $headers = ['Accept' => 'application/json','Authorization' => "Bearer $this->token"];
        
        $response = $this->get('api/housekeepingServices/acceptedOrders/'.$hkOrder->id, $headers);
    
        $response->assertOk();
    
        $response->assertJson($this->successJson(
            [
                "id" => $hkOrder->id,
                "orderCode" => config('mock_data.hkOrderCode'),
                "customerName" => $this->customer->name,
                "desireDate"=> config('mock_data.desireDate'),
                "desireTime"=> config('mock_data.desireTime'),
                "desireTimeTo"=> null,
                "phone" => config('mock_data.phone'),
                "address" => config('mock_data.address'),
                "category" => config('mock_data.hkCompanyServiceType.name'),
                "serviceName" => config('mock_data.hkServiceType'),
                "duration" => null,
                "squareFeet" => config('mock_data.squareFeet'),
                "eta" => config('mock_data.eta'),
                "point" => config('mock_data.point'),
                "pricePerPoint" => config('point.houseKeepingService.price_per_point'),
                "orderStatus" => config('mock_data.orderStatus.inProgress'),
                "lat" => config('mock_data.latitude'),
                "long" =>  config('mock_data.longitude'),
                "totalPrice" => $this->voucher->net_amount,
                "zone" => $this->zones[config('mock_data.zoneId')],
                "township" => [
                    "id"=>  $township->id,
                    "name"=> $township->township_name
                ],
                "vouchers"=>[]
            ],
            $this->successStatusCode,
            $this->successMsg
        ));
    }

    //Accepted Order List Failed
    public function testGetAcceptedOrderListFail_WhenServiceIdIsInvalid()
    {
        $this->createAirconOrder($this->customer, $this->vendorInfo,config('mock_data.ariconServiceId'));
        
        $headers = ['Accept' => 'application/json','Authorization' => "Bearer $this->token"];
        
        $response = $this->get('api/services/111111/acceptedOrders?nextId=0', $headers);

        $response->assertStatus($this->badRequestStatusCode);
        
        $response->assertJson($this->failedJson());
    }

    //Accepted Aircon order details Failed
     public function testGetAcceptedAirconOrderDetailsFail_WhenOrderIdIsInvalid()
     {
        $airconOrder = $this->createAirconOrder($this->customer, $this->vendorInfo, config('mock_data.ariconServiceId'));

        $serviceType = $this->createAirconServiceType(config('mock_data.ariconServiceId'));

        $this->createAirconOrderDetails($airconOrder, $serviceType);

        $headers = ['Accept' => 'application/json','Authorization' => "Bearer $this->token"];
        
        $response = $this->get('api/airConServices/acceptedOrders/99999999', $headers);

        $response->assertStatus($this->badRequestStatusCode);
        
        $response->assertJson($this->failedJson());
    }

    //Accepted Housekeeping order details Failed
    public function testGetAcceptedHousekeepingOrderDetailsFail_WhenOrderIdIsInvalid()
    {
       $hkOrder = $this->createHouseKeepingFreelancerOrder($this->customer, $this->vendorInfo, config('mock_data.houseKeepingServiceId'));

       $serviceType = $this->createHouseKeepingServiceType(config('mock_data.houseKeepingServiceId'));

       $this->createHouseKeepingFreelancerOrderDetails($hkOrder, $serviceType);

       $headers = ['Accept' => 'application/json','Authorization' => "Bearer $this->token"];
       
       $response = $this->get('api/housekeepingServices/acceptedOrders/99999999', $headers);

       $response->assertStatus($this->badRequestStatusCode);
       
       $response->assertJson($this->failedJson());
    }

    public function createAirconOrder($customer, $vendor, $serviceId)
    {
        return Order::create([
            'order_code' => config('mock_data.orderCode'),
            'vendor_id' => $vendor->id,
            'customer_id' => $customer->id,
            'service_category_id' => $serviceId,
            'desire_date' => config('mock_data.desireDate'),
            'desire_time' => config('mock_data.desireTime'),
            'order_status' => config('mock_data.orderStatus.inProgress'),
            'phone' => config('mock_data.phone'),
            'address' => config('mock_data.address'),
            'zone_id' => config('mock_data.zoneId'),
            'township_id' => config('mock_data.townshipId'),
            'address_latitude' => config('mock_data.latitude'),
            'address_longitude' => config('mock_data.longitude')
        ]);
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

    public function createHouseKeepingFreelancerOrder($customer, $vendor, $serviceId)
    {
        return Order::create([
            'order_code' => config('mock_data.hkOrderCode'),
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

    public function createHouseKeepingFreelancerOrderDetails($order, $serviceType)
    {
        return HousekeepingServiceOrderDetail::create([
            'order_id' => $order->id,
            'service_type_id' => $serviceType->id,
            'duration' => config('mock_data.duration'),
            'square_feet' => null,
            'note' => config('mock_data.note'),
            'price' => config('mock_data.price'),
            'total_price' => config('mock_data.totalPrice')
        ]);
    }

    public function createHouseKeepingCompanyOrder($customer, $vendor, $serviceId, $subserviceId)
    {
        return Order::create([
            'order_code' => config('mock_data.hkOrderCode'),
            'vendor_id' => $vendor->id,
            'customer_id' => $customer->id,
            'service_category_id' => $serviceId,
            'sub_service_category_id' => $subserviceId,
            'desire_date' => config('mock_data.desireDate'),
            'desire_time' => config('mock_data.desireTime'),
            'desire_time_to' => null,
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

    public function createHouseKeepingCompanyOrderDetails($order, $serviceType)
    {
        return HousekeepingServiceOrderDetail::create([
            'order_id' => $order->id,
            'service_type_id' => $serviceType->id,
            'duration' => null,
            'square_feet' => config('mock_data.squareFeet'),
            'note' => config('mock_data.note'),
            'price' => config('mock_data.price'),
            'total_price' => config('mock_data.totalPrice')
        ]);
    }

    public function createAirconServiceType($serviceId)
    {
        return ServiceType::create([
            'service_category_id' => $serviceId,
            'service_name' => config('mock_data.airConserviceType'),
        ]);
    }

    public function createHouseKeepingServiceType($serviceId)
    {
        return ServiceType::create([
            'service_category_id' => $serviceId,
            'service_name' => config('mock_data.hkServiceType'),
        ]);
    }

    public function createServiceCategory($serviceName)
    {
        return ServiceCategory::create([
            'name' => $serviceName
        ]);
    }

    public function createHousekeepingServiceCategory($serviceName)
    {
        return ServiceCategory::create([
            'id' => 2,
            'name' => $serviceName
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
            'price' => config('mock_data.price'),
            'point' => config('mock_data.point'),
            'desire_time' => config('mock_data.estDuration'),
            'status' => config('mock_data.orderStatus.inProgress'),
            'vendor_user_id'=>$vendorUserId
        ]);
    }
}
