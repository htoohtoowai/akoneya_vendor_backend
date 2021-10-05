<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\Order;
use App\Models\OrderVendor;
use App\Models\ClientDeviceToken;
use App\Models\HousekeepingService\HousekeepingServiceOrderDetail;
use App\Models\Service\ServicePrice;
use App\Models\Transaction;
use App\Models\Vouchers\VoucherMaster;
use App\Models\Vouchers\VoucherDetail;
use App\Models\Quotation;

class HKCompanyOrderTest extends TestCase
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
    }
  
    public function createTsp()
    {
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

    public function createHKCompanyVoucher()
    {
        $voucherMaster = VoucherMaster::create([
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
                    'voucher_master_id'=> $voucherMaster->id,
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

        return $voucherMaster;
    }

    public function createHKCompanyOrder($orderStatus)
    {
        $this->createVendorAvailableService($this->vendorInfo->id, $this->hkId);
        $order = Order::create([
            'order_code' => config('mock_data.orderCode'),
            'vendor_id' => $this->vendorInfo->id,
            'customer_id' => 1,
            'service_category_id' => $this->hkId,
            'sub_service_category_id'   => $this->createHKCompanyServiceType($this->hkId)->id,
            'desire_date' => config('mock_data.desireDate'),
            'desire_time' => config('mock_data.desireTime'),
            'order_status' => $orderStatus,
            'phone' =>  config('mock_data.phone'),
            'address' =>  config('mock_data.address'),
            'zone_id' => config('mock_data.zoneId'),
            'township_id' => config('mock_data.townshipId'),
            'point' => config('mock_data.point'),
            'total_price' => config('mock_data.totalPrice'),
            'address_latitude'  => config('mock_data.latitude'),
            'address_longitude' => config('mock_data.longitude'),
        ]);

        $serviceTypeId = $this->createHKCompanyOrderDetail($order->id);
        
        if ($orderStatus !== 0) {
            $this->createHKCompanyOrderConfirmTransaction($order->id, $orderStatus);
        }

        $this->createHKCompanyServicePrice($this->vendorInfo->id, $this->hkId, $serviceTypeId);

        return $order;
    }

    public function createHKCompanyOrderDetail($orderId)
    {
        $subServiceCategoryId =  $this->createHKCompanySubServiceCategory->id;

        $serviceTypeId = $this->createHKCompanyServiceType($subServiceCategoryId)->id;

        HousekeepingServiceOrderDetail::create([
            'order_id' => $orderId,
            'service_type_id' => $serviceTypeId,
            'duration' => null,
            'square_feet' => config('mock_data.squareFeet'),
            'note' =>config('mock_data.note'),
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
            'price' =>config('mock_data.price'),
            'qty'=>config('mock_data.hkCompanySubServiceType.qty'),
            'unit' => config('mock_data.hkCompanySubServiceType.priceUnit'),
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

    public function createHKCompanyOrderConfirmTransaction(int $orderId = 0, int $orderStatus = 1)
    {
        return Transaction::create([
            'reference_id' => $orderId,
            'service_id' => $this->hkId,
            'customer_id' => $this->customer->id,
            'vendor_id' => $this->vendorInfo->id,
            'status' => $orderStatus,
            'vendor_user_id' => $this->user->id
        ]);
    }

    public function testConfirmHKComOrderSuccessfully()
    {
        $orderId = $this->createHKCompanyOrder($this->pendingOrderStatus)->id;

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
            )
        );
    }

    public function testDoneHouseKeepingCompanyOrderSuccessfully()
    {
        $orderId = $this->createHKCompanyOrder($this->inProgressOrderStatus)->id;

        $response = $this->json('GET', 'api/services/' . $this->hkId . '/orders/' . $orderId . '/doneHousekeepingOrder', [], $this->headers);

        $response->assertOk();
        $response->assertJson(
            $this->successJson(
                null,
                $this->successStatusCode,
                $this->successMsg
            )
        );
    }

    public function testRejectHouseKeepingCompanyOrderSuccessfully()
    {
        $orderId = $this->createHKCompanyOrder($this->inProgressOrderStatus)->id;

        $response = $this->json('GET', 'api/services/' . $this->hkId . '/orders/' . $orderId . '/cancelOrder', [], $this->headers);

        $response->assertOk();
        $response->assertJson(
            $this->successJson(
                null,
                $this->successStatusCode,
                $this->successMsg
            )
        );
    }

    public function testDoneHouseKeepingCompanyOrderWithVoucherSuccessfully()
    {
        $orderId = $this->createHKCompanyOrder($this->inProgressOrderStatus)->id;

        $requestBody = [
            "orderId"=> $orderId,
            "discountPercent" => "",
            "discountAmount" => 2000,
            "remark" => "Data Prepare",
            "sign" => null,
            "details" => [
                [
                    "serviceTypeId" => 4,
                    "isFreeText" => true,
                    "description" => "House keeping",
                    "isFoc" => false,
                    "price" => -500,
                    "qty" => 5,
                    "discountPercent" => "",
                    "discountAmount" => 2000
                ]
            ]
        ];

        $response = $this->json('POST', 'api/v1.1/housekeeping/orders/done', $requestBody, $this->headers);

        $response->assertOk();
        $response->assertJson(
            $this->successJson(
                null,
                $this->successStatusCode,
                $this->successMsg
            )
        );
    }


    public function testVoucherRecreateHKCompanySuccessfully()
    {
        $orderId = $this->createHKCompanyOrder($this->doneOrderStatus)->id;
        $voucherId = $this->createHKCompanyVoucher()->id;

        $requestBody = [
            "orderId" => $orderId,
            "oldVoucherId" => $voucherId,
            "discountPercent" => null,
            "discountAmount" => 0,
            "remark" => "Data Prepare",
            "sign" => null,
            "details" => [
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


    public function testHousekeepingCompanyOrderDetailSuccessfully()
    {
        $order= $this->createHKCompanyOrder($this->pendingOrderStatus);
        $this->createHKCompanyOrderDetail($order->id);
        $quotation = $this->createQuotation($order->id, $this->vendorInfo->id);
        $response = $this->json('GET', 'api/housekeeping/orders/'.$order->id, [], $this->headers);
        $response->assertJson($this->successJson(
            [
                "id" => $order->id,
                "orderCode" => config('mock_data.orderCode'),
                "customerName" => config('mock_data.name'),
                "desireDate" => config('mock_data.desireDate'),
                "desireTime" => config('mock_data.desireTime'),
                "category" => config('mock_data.hkCompanySubServiceType.name'),
                "serviceName" => config('mock_data.hkCompanySubServiceType.serviceName'),
                "duration" =>  null,
                "squareFeet" => config('mock_data.squareFeet'),
                "point" => config('mock_data.point'),
                "pricePerPoint" =>config('point.houseKeepingService.price_per_point'),
                "orderStatus" => config('enums.orderStatus.pending'),
                "totalPrice" =>  config('mock_data.totalPrice'),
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
