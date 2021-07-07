<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\Order;
use App\Models\OrderVendor;
use App\Models\Vendors\VendorInformation;
use App\Models\Vouchers\VoucherMaster;
use App\Models\Vouchers\VoucherDetail;
use App\Models\Vendors\VendorUser;
use App\Models\ClientDeviceToken;
use App\Models\HousekeepingService\HousekeepingServiceOrderDetail;
use App\Models\Service\ServicePrice;

class HKfreelancerTest extends TestCase
{
    public function setUp(): void
    {
        parent::setUp();
        $this->pendingOrderStatus = config('enums.orderStatus.pending');
        $this->inProgressOrderStatus = config('enums.orderStatus.inProgress');
        $this->doneOrderStatus = config('enums.orderStatus.done');
        $this->rejectedOrderStatus = config('enums.orderStatus.rejected');
        $this->cancelledOrderStatus = config('enums.orderStatus.cancelled');
        $this->serviceCategory = $this->createServiceCategory();
        $this->hkId = config('enums.serviceCategory.housekeeping');
        $this->createHkFreelancerVendor();
    }
    
    public function createHkFreelancerVendor()
    {
        $this->vendorinfo =  VendorInformation::create([
            'name' => "HK Freelance Vendor",
            'vendor_group_id' => 1,
            'business_id' => config('mock_data.vendorInfo.businessId'),
            'business_logo' => config('mock_data.vendorInfo.businessLogo'),
            'license_photo' => config('mock_data.vendorInfo.licensePhoto'),
            'warranty' => '2',
            'email' => config('mock_data.vendorInfo.email'),
            'phone' => config('mock_data.vendorInfo.phone'),
            'address' => config('mock_data.vendorInfo.address'),
            'is_individual' => 1,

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

    public function createOrderVendors($order)
    {
        return OrderVendor::create(
            [
                'vendor_id' => $this->vendorInfo->id,
                'order_id'  => $order->id,
                'service_category_id'  => $order->service_category_id
            ]
        );
    }

    public function createHKFreelancerOrder($orderStatus)
    {
        $this->createVendorAvailableService($this->vendorInfo->id,$this->hkId);

        $order = Order::create([
            'order_code' => mt_rand(1001,9999),
            'vendor_id' => $this->vendorInfo->id,
            'customer_id' => 1,
            'service_category_id' => $this->hkId,
            'sub_service_category_id'   => $this->createHKCompanyServiceType($this->hkId)->id,
            'desire_date' => '2021-04-28',
            'desire_time' => '13:00:00',
            'order_status' => $orderStatus,
            'phone' =>  config('mock_data.phone'),
            'address' =>  config('mock_data.address'),
            'zone_id' => 9,
            'township_id' => 1,
            'point' => 200,
            'order_status' => 0 ,
            'address_latitude'  => 33333.56,
            'address_longitude' => 33333.454,
        ]);

        $serviceTypeId = $this->createHKFreelancerOrderDetail($order->id);

        $this->createHKCompanyServicePrice($this->vendorInfo->id, $this->hkId, $serviceTypeId);

        return $order;
    }

    public function createHkDoneOrder()
    {
        Order::create([
            'order_code' => mt_rand(1001,9999),
            'vendor_id' => $this->vendorInfo->id,
            'customer_id' => 1,
            'service_category_id' => $this->hkId,
            'sub_service_category_id'   => $this->createHKCompanyServiceType($this->hkId)->id,
            'desire_date' => '2021-04-28',
            'desire_time' => '13:00:00',
            'order_status' => 2,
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

    public function createHKFreelancerOrderDetail($orderId)
    {
        $subServiceCategoryId =  $this->createHKCompanySubServiceCategory->id;

        $serviceTypeId = $this->createHKCompanyServiceType($subServiceCategoryId)->id;

        HousekeepingServiceOrderDetail::create([
            'order_id' => $orderId,
            'service_type_id' => $serviceTypeId,
            'duration' => 1,
            'note' =>"notes",
            'price'=>200 ,
            'total_price' => 200,  
        ]);

        return $serviceTypeId;

    }

    public function createHKCompanyServicePrice($vendorId,$categoryId,$serviceTypeId)
    {

        ServicePrice::create([
            'service_category_id' =>$categoryId,
            'service_type_id' => $serviceTypeId,
            'vendor_id' =>$vendorId,
            'price' =>"notes",
            'qty'=>1 ,
            'unit' => 200,  
        ]);

    }

    public function createHKVoucher()
    {
        $voucher = VoucherMaster::create([
            'voucher_code'=> config('mock_data.voucherInfo.voucherCode'),
            'order_id'=> 1,
            'customer_id' => $this->customer->id,
            'vendor_id' =>$this->vendorInfo->id,
            'total_price'=> 200,
            'discount_percent' => 0,
            'discount_amount' => 0,
            'net_amount'=> 200,
            'status' => config('mock_data.voucherInfo.activeStatus'),
            'date' => now(),
            'remark' => "Housekeeping Freelance Vendor Voucher 1",
            'sign' =>null,
        ]);
        VoucherDetail::insert(
            [
                [
                    'voucher_master_id'=> $voucher->id,
                    'service_type_id'=> config('mock_data.voucherInfo.serviceTypeIdTwo'),
                    'price' =>  200,
                    'qty' =>   1,
                    'discount_percent' =>  0,
                    'discount_amount' => null,
                    'line_total'=>  500,
                    'description' => null
                ]
            ]
        );

        return $voucher;
    }

    public function testHkComfirmAndDoneOrderSuccess()
    {
        $orderId = $this->createHKFreelancerOrder($this->pendingOrderStatus)->id;
        $requestBody = [
            "orderId"=> $orderId,
            "serviceCategoryId"=>$this->hkId,
            "arrivalTime"=>"13:00",
            "manPower"=>5,
            "vehicle"=>"8H/12345",
            "estDuration"=>2
        ];

        $response = $this->json('POST', 'api/orders/confirm', $requestBody, $this->headers);

        $response->assertCreated();
        $response->assertJson(
            $this->successJson(
                null,
                $this->createStatusCode,
                $this->createSuccessMsg
            ));

        $response = $this->get('api/services/2/orders/1/doneHousekeepingOrder', $this->headers);
        $response->assertJson(
            $this->successJson(
                null,
                $this->successStatusCode,
                $this->successMsg
            ));
    }

    public function testHkComfirmAndDoneOrderVersion11Success()
    {
        $orderId = $this->createHKFreelancerOrder($this->pendingOrderStatus)->id;
        $requestBody = [
            "orderId"=> $orderId,
            "serviceCategoryId"=>$this->hkId,
            "arrivalTime"=>"13:00",
            "manPower"=>5,
            "vehicle"=>"8H/12345",
            "estDuration"=>2
        ];

        $response = $this->json('POST', 'api/orders/confirm', $requestBody, $this->headers);

        $response->assertCreated();
        $response->assertJson(
            $this->successJson(
                null,
                $this->createStatusCode,
                $this->createSuccessMsg
            ));

        $requestBody = [
            "orderId"=>1,
            "discountPercent"=>"",
            "discountAmount"=>0,
            "remark"=>"HK freelance vendor v1.1 order prepare",
            "sign"=>null,
            "details"=>[
                [
                    "serviceTypeId" => 4,
                    "isFreeText" => true,
                    "description"=>"House keeping freelance",
                    "isFoc"=>false,
                    "price"=>400,
                    "qty"=>1,
                    "discountPercent"=> "",
                    "discountAmount"=>0
                ],
                ]
        ];

        $response = $this->json('POST', 'api/v1.1/housekeeping/orders/done', $requestBody, $this->headers);
        $response->assertJson(
            $this->successJson(
                null,
                $this->successStatusCode,
                $this->successMsg
            ));
    }

    public function testHkDoneVoucherRecreateSuccess()
    {
        $this->createHkDoneOrder();
        $voucher = $this->createHKVoucher();

        $requestBody = [
            "orderId"=>1,
            "oldVoucherId"=>$voucher->id,
            "discountPercent"=>null,
            "discountAmount"=>0,
            "remark"=>"HK Freelance Voucher Recreate",
            "sign"=>null,
            "details"=>[
                [
                 "serviceTypeId" => config('mock_data.voucherInfo.serviceTypeIdTwo'),
                 "isFreeText" => false,
                 "description"=>null,
                 "isFoc"=>false,
                 "price"=>200,
                 "qty"=>2,
                 "discountPercent"=>null,
                 "discountAmount"=>0,
                ]
            ]
        ];

        $response = $this->json('POST', 'api/voucher', $requestBody, $this->headers);
        $response->assertOk();
        $response->assertJson(
            $this->successJson(
                null,
                $this->successStatusCode,
                $this->successMsg
            )
        );
    }


    public function testConfirmHkComfirmAndCancelOrderSuccess()
    {
        $orderId = $this->createHKFreelancerOrder($this->pendingOrderStatus)->id;
        $requestBody = [
            "orderId"=> $orderId,
            "serviceCategoryId"=>$this->hkId,
            "arrivalTime"=>"13:00",
            "manPower"=>5,
            "vehicle"=>"8H/12345",
            "estDuration"=>2
        ];

        $response = $this->json('POST', 'api/orders/confirm', $requestBody, $this->headers);
        
        $response->assertCreated();
        $response->assertJson(
            $this->successJson(
                null,
                $this->createStatusCode,
                $this->createSuccessMsg
            ));

        $response = $this->get('api/services/2/orders/1/cancelOrder', $this->headers);
        $response->assertJson(
            $this->successJson(
                null,
                $this->successStatusCode,
                $this->successMsg
            ));
    }
}
