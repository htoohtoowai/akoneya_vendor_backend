<?php

namespace Tests\Feature\FoodShop;

use App\Models\Address;
use App\Models\ElectricalService\ServiceArea;
use App\Models\Foods\FoodMenu;
use App\Models\Foods\FoodMenuAddon;
use App\Models\Foods\FoodMenuOption;
use App\Models\Foods\FoodOrderDetail;
use App\Models\Order;
use App\Models\OrderVendor;
use App\Models\Service\ServiceCategory;
use App\Models\Township;
use App\Models\Vendors\VendorAvaliableService;
use App\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class OrderListAndDetailTest extends TestCase
{
    public function setUp(): void
    {
        parent::setUp();
        $this->createFoodShopServiceCategory = $this->createFoodShopServiceCategory();
        $this->zones = config('zones.zoneSelections');
        $this->foodMenu = $this->createFoodMenu();
        $this->foodMenuOption = $this->createFoodMenuOption($this->foodMenu->id);
        $this->foodAddon = $this->createFoodAddOns($this->foodMenu->id);
    }

    public function testFoodOrderListSuccessfully()
    {
        $foodServiceId = $this->createFoodShopServiceCategory->id;
        $orderAddress = $this->createOrderAddress($this->customer);

        $foodOrder = $this->createFoodShopServiceOrder($this->customer, null, $foodServiceId, config('enums.orderStatus.pending'),$orderAddress->id);

        $township = Township::where('zone_id', config('mock_data.zoneId'))->first();
        $headers = ['Accept' => 'application/json','Authorization' => "Bearer $this->token"];

        $this->createVendorAvaliableService($foodServiceId, $foodOrder);

        $voucher = $this->createVoucher($foodOrder->id);
        $this->createArea($foodServiceId, $foodOrder);

        $this->createOrderVendorsSuccessfully($foodOrder);
   

        $response = $this->get('/api/food-shops/orders', $headers);
        
        $response->assertOk();
        $response->assertJson($this->successJson(
            [
                "data" => [
                    [
                        "id" => $foodOrder->id,
                        "orderCode" => $foodOrder->order_code,  
                        "customer" => $this->customer->name,
                        "orderedAddress" => [
                            "id" => $orderAddress->id,
                            "name" => $orderAddress->name,
                            "phone" =>  $orderAddress->phone,
                            "address" => $orderAddress->address,
                            "lat" => $orderAddress->lat,
                            "long" => $orderAddress->long,
                            "zone" => $this->zones[config('mock_data.zoneId')],
                            "township" => [
                                "id"=>  $township->id,
                                "name"=> $township->township_name
                            ],
                        ],
                        "desireDate"=> config('mock_data.desireDate'),
                        "desireTime"=> config('mock_data.desireTime'),
                        "totalPrice" => $voucher->net_amount,
                        "orderStatus" => $foodOrder->order_status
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

    public function testFoodOrderDetailSuccessfully()
    {
        $foodServiceId = $this->createFoodShopServiceCategory->id;
        $orderAddress = $this->createOrderAddress($this->customer);
        $township = Township::where('zone_id', config('mock_data.zoneId'))->first();

        $foodOrder = $this->createFoodShopServiceOrder($this->customer, null, $foodServiceId, config('enums.orderStatus.pending'),$orderAddress->id);
        $foodOrderDetail = $this->createFoodOrderDetail($foodOrder);
        $headers = ['Accept' => 'application/json','Authorization' => "Bearer $this->token"];

    
        $response = $this->get('/api/food-shops/orders/'.$foodOrder->id, $headers);
        
        $response->assertOk();
        $response->assertJson($this->successJson(
            [
                "id"=> $foodOrder->id,
                "orderCode"=> $foodOrder->order_code,
                "orderStatus"=> $foodOrder->order_status,
                "deliveryFee" => config('enums.deliveryFee'),
                "totalPrice"=> $foodOrder->total_price,
                "customer"=> $this->customer->name,
                "orderedAddress" => [
                    "id" => $orderAddress->id,
                    "name" => $orderAddress->name,
                    "phone" =>  $orderAddress->phone,
                    "address" => $orderAddress->address,
                    "lat" => $orderAddress->lat,
                    "long" => $orderAddress->long,
                    "zone" => $this->zones[config('mock_data.zoneId')],
                    "township" => [
                        "id"=>  $township->id,
                        "name"=> $township->township_name
                    ],
                ],
                "details" => [
                    [
                        "id" => $foodOrderDetail->id,
                        "foodMenu" => [
                            "id" => $this->foodMenu->id,
                            "name" => $this->foodMenu->name,
                            "description" => $this->foodMenu->description
                        ],
                        "option" => [
                            "id" =>  $this->foodMenuOption->id,
                            "name" =>  $this->foodMenuOption->name,
                            "price" =>  $this->foodMenuOption->price,
                        ],
                        "addons"=> null,
                        "quantity" => $foodOrderDetail->qty,
                        "price" => $foodOrderDetail->price,
                        "totalPrice" => $foodOrderDetail->total_price
                    ]
                ],
                "review" => null
            ],
            $this->successStatusCode,
            $this->successMsg
        ));

    }

    public function createFoodMenu()
    {
        return  FoodMenu::create([
                    'name' => config('mock_data.foodShopInfo.menu'),
                    'description' => config('mock_data.foodShopInfo.menu_description')
                ]);
    }

    public function createFoodAddOns($menuId)
    {
        return  FoodMenuAddon::create([
            'food_menu_id' => $menuId,
            'name' => config('mock_data.foodShopInfo.addon'),
            'price' => config('mock_data.foodShopInfo.addon_price')
        ]);
    }

    public function createFoodMenuOption($menuId)
    {
        return FoodMenuOption::create([
            'food_menu_id' => $menuId,
            'name' => config('mock_data.foodShopInfo.option'),
            'price' => config('mock_data.foodShopInfo.option_price')
        ]);
    }

    public function createFoodOrderDetail($order)
    {
        return FoodOrderDetail::create([
            'order_id' => $order->id,
            'food_menu_id' => $this->foodMenu->id,
            'option_id' => $this->foodMenuOption->id,
            'price' => config('mock_data.foodOrderDetail.price'), 
            'qty' => config('mock_data.foodOrderDetail.qty'), 
            'total_price' => config('mock_data.foodOrderDetail.total_price')
        ]);
    }

    public function createFoodShopServiceCategory()
    {
        return ServiceCategory::create([
            'id' => 3,
            'name' => config('mock_data.foodServiceName')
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

    public function createFoodShopServiceOrder($customer, $vendor, $serviceId, $status,$addressId)
    {
        return Order::create([
            'order_code' => mt_rand(1001, 9999),
            'vendor_id' => $vendor ? $vendor->id : 1,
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

    public function createVendorAvaliableService($serviceId,$order)
    {
        return VendorAvaliableService::create([
            'service_category_id' => $serviceId,
            'vendor_id'     => $order->vendor_id,
        ]);
    }

    public function createArea($serviceId, $order)
    {
        return ServiceArea::create([
            'service_category_id' => $serviceId,
            'vendor_id' => $order->vendor_id,
            'zone_id' => $order->zone_id,
            'township_id' => $order->township_id,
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
}
