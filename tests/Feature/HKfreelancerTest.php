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
use App\Models\Quotation;
use App\Models\VendorDeviceToken;
use App\User;
use JWTAuth;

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
        $this->freelancerVendor = $this->createHkFreelancerVendor();
        $this->user = $this->createUser($this->freelancerVendor->id);
        $this->vendorDeviceTokens = $this->createFreelanceVendorDeviceTokens($this->user->id);
        $this->token = JWTAuth::fromUser($this->user);
        $this->freelancerVendorHeaders = ['Accept' => 'application/json','Authorization' => "Bearer $this->token"];
        $this->createVendorAvailableService($this->freelancerVendor->id, $this->hkId);
    }
    
    public function createHkFreelancerVendor()
    {
        return  VendorInformation::create([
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
                'vendor_id' => $this->freelancerVendor->id,
                'order_id'  => $order->id,
                'service_category_id'  => $order->service_category_id
            ]
        );
    }

    public function createHKFreelancerOrder($orderStatus)
    {
        $this->createVendorAvailableService($this->freelancerVendor->id, $this->hkId);

        $order = Order::create([
            'order_code' =>  config('mock_data.orderCode'),
            'vendor_id' => $this->freelancerVendor->id,
            'customer_id' =>  config('mock_data.customerId'),
            'service_category_id' => $this->hkId,
            'sub_service_category_id'   => $this->createHKCompanyServiceType($this->hkId)->id,
            'desire_date' => config('mock_data.desireDate'),
            'desire_time' => config('mock_data.desireTime'),
            "desire_time_to" => config('mock_data.desireTimeTo'),
            'order_status' => $orderStatus,
            'phone' =>  config('mock_data.phone'),
            'address' =>  config('mock_data.address'),
            'zone_id' => config('mock_data.zoneId'),
            'township_id' => config('mock_data.townshipId'),
            'point' => config('mock_data.point'),
            'total_price' => config('mock_data.totalPrice'),
            'is_individual' => config('mock_data.isIndividual'),
            'address_latitude'  => config('mock_data.latitude'),
            'address_longitude' => config('mock_data.longitude'),
        ]);

        $serviceTypeId = $this->createHKFreelancerOrderDetail($order->id);
        $this->createOrderVendors($order);
        $this->createHKCompanyServicePrice($this->freelancerVendor->id, $this->hkId, $serviceTypeId);

        return $order;
    }

    public function createHkDoneOrder()
    {
        Order::create([
            'order_code' => config('mock_data.orderCode'),
            'vendor_id' => $this->freelancerVendor->id,
            'customer_id' => config('mock_data.customerId'),
            'service_category_id' => $this->hkId,
            'sub_service_category_id'   => $this->createHKCompanyServiceType($this->hkId)->id,
            'desire_date' => config('mock_data.desireDate'),
            'desire_time' => config('mock_data.desireTime'),
            "desire_time_to" => config('mock_data.desireTimeTo'),
            'order_status' => $this->doneOrderStatus ,
            'phone' =>  config('mock_data.phone'),
            'address' =>  config('mock_data.address'),
            'zone_id' => config('mock_data.zoneId'),
            'township_id' => config('mock_data.townshipId'),
            'point' => config('mock_data.point'),
            'total_price' => config('mock_data.totalPrice'),
            'is_individual' => config('mock_data.isIndividual'),
            'address_latitude'  => config('mock_data.latitude'),
            'address_longitude' => config('mock_data.longitude'),
        ]);
    }

    public function createHKFreelancerOrderDetail($orderId)
    {
        $subServiceCategoryId =  $this->createHKCompanySubServiceCategory->id;

        $serviceTypeId = $this->createHKCompanyServiceType($subServiceCategoryId)->id;

        HousekeepingServiceOrderDetail::create([
            'order_id' => $orderId,
            'service_type_id' => $serviceTypeId,
            "duration" =>  config('mock_data.duration'),
            "note" => config('mock_data.note'),
            'price'=>config('mock_data.price') ,
            'total_price' => config('mock_data.totalPrice') ,
        ]);

        return $serviceTypeId;
    }

    public function createHKCompanyServicePrice($vendorId, $categoryId, $serviceTypeId)
    {
        ServicePrice::create([
            'service_category_id' =>$categoryId,
            'service_type_id' => $serviceTypeId,
            'vendor_id' =>$vendorId,
            'price' =>config('mock_data.price') ,
            'qty'=>config('mock_data.hkCompanySubServiceType.qty'),
            'unit' => config('mock_data.hkCompanySubServiceType.priceUnit'),
        ]);
    }

    public function createHKVoucher()
    {
        $voucher = VoucherMaster::create([
            'voucher_code'=> config('mock_data.voucherInfo.voucherCode'),
            'order_id'=> 1,
            'customer_id' => $this->customer->id,
            'vendor_id' =>$this->freelancerVendor->id,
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
        $order = $this->createHKFreelancerOrder($this->pendingOrderStatus);
        $requestBody = [
            "orderId"=>$order->id,
            "serviceCategoryId"=>$this->hkId,
            "arrivalTime"=>"13:00",
            "manPower"=>5,
            "vehicle"=>"8H/12345",
            "estDuration"=>2
        ];
        $response = $this->json('POST', 'api/orders/confirm', $requestBody, $this->freelancerVendorHeaders);
        $response->assertCreated();
        $response->assertJson(
            $this->successJson(
                null,
                $this->createStatusCode,
                $this->createSuccessMsg
            )
        );

        $response = $this->get('api/services/2/orders/1/doneHousekeepingOrder', $this->freelancerVendorHeaders);
        $response->assertJson(
            $this->successJson(
                null,
                $this->successStatusCode,
                $this->successMsg
            )
        );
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

        $response = $this->json('POST', 'api/orders/confirm', $requestBody, $this->freelancerVendorHeaders);

        $response->assertCreated();
        $response->assertJson(
            $this->successJson(
                null,
                $this->createStatusCode,
                $this->createSuccessMsg
            )
        );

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

        $response = $this->json('POST', 'api/v1.1/housekeeping/orders/done', $requestBody, $this->freelancerVendorHeaders);
        $response->assertJson(
            $this->successJson(
                null,
                $this->successStatusCode,
                $this->successMsg
            )
        );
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

        $response = $this->json('POST', 'api/voucher', $requestBody, $this->freelancerVendorHeaders);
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

        $response = $this->json('POST', 'api/orders/confirm', $requestBody, $this->freelancerVendorHeaders);
        
        $response->assertCreated();
        $response->assertJson(
            $this->successJson(
                null,
                $this->createStatusCode,
                $this->createSuccessMsg
            )
        );

        $response = $this->get('api/services/2/orders/1/cancelOrder', $this->freelancerVendorHeaders);
        $response->assertJson(
            $this->successJson(
                null,
                $this->successStatusCode,
                $this->successMsg
            )
        );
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

    public function createFreelanceVendorDeviceTokens($vendorUserId)
    {
        VendorDeviceToken::create([
        'vendor_user_id' => $vendorUserId,
        'device_id' => config('mock_data.updateDeviceId'),
        'device_token' => config('mock_data.updateDeviceToken'),
        'device_os_type' => 'ios',
        'last_actived_at' => now(),
        ]);
    }

    public function testHousekeepingFreelancerOrderDetailSuccessfully()
    {
        $order= $this->createHKFreelancerOrder($this->pendingOrderStatus);
        $quotation = $this->createQuotation($order->id, $this->freelancerVendor->id);
        $response = $this->get('api/housekeeping/orders/'.$order->id, $this->freelancerVendorHeaders);
        $response->assertJson($this->successJson(
            [
                "id" => $order->id,
                "orderCode" => config('mock_data.orderCode'),
                "customerName" => config('mock_data.name'),
                "desireDate" => config('mock_data.desireDate'),
                "desireTime" => config('mock_data.desireTime'),
                "desireTimeTo" => config('mock_data.desireTimeTo'),
                "category" => config('mock_data.hkCompanySubServiceType.name'),
                "serviceName" => config('mock_data.hkCompanySubServiceType.serviceName'),
                "duration" => config('mock_data.duration'),
                "squareFeet" => null,
                "point" => config('mock_data.point'),
                "pricePerPoint" =>config('point.houseKeepingService.price_per_point'),
                "orderStatus" => config('enums.orderStatus.pending'),
                "totalPrice" => config('mock_data.duration')* config('mock_data.totalPrice'),
                "zone" =>[
                    "id" => config('mock_data.zoneId'),
                    "name" => config('mock_data.zoneName')
                ],
                "township" => [
                    "id" =>  config('mock_data.townshipId'),
                    "name" => config('mock_data.townshipName')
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
}
