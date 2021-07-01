<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\Order;

class VoucherTest extends TestCase
{
    public function setUp(): void
    {
        parent::setUp();
        $this->order = $this->createOrder();
        $this->voucher = $this->createVoucher($this->order->id);
        $this->createVoucherDetail = $this->createVoucherDetail($this->voucher);

    }

    public function testVoucherRecreateSuccessfully()
    {
        $requestBody = [
            "orderId"=>config('mock_data.orderData.orderId'),
            "oldVoucherId"=>$this->voucher->id,
            "discountPercent"=>null,
            "discountAmount"=>config('mock_data.voucherInfo.discountAmount'),
            "remark"=>config('mock_data.remark'),
            "sign"=>null,
            "details"=>[
                [
                "serviceTypeId" => config('mock_data.voucherInfo.serviceTypeIdOne'),
                 "isFreeText" => false,
                 "description"=>null,
                 "isFoc"=>false,
                 "price"=>config('mock_data.voucherInfo.price'),
                 "qty"=>config('mock_data.voucherInfo.qty'),
                 "discountPercent"=>null,
                 "discountAmount"=>config('mock_data.voucherInfo.discountAmount'),
                ],
                [
                "serviceTypeId" => config('mock_data.voucherInfo.serviceTypeIdTwo'),
                 "isFreeText" => false,
                 "description"=>null,
                 "isFoc"=>false,
                 "price"=>config('mock_data.voucherInfo.price'),
                 "qty"=>config('mock_data.voucherInfo.qty'),
                 "discountPercent"=>config('mock_data.voucherInfo.discountPercent'),
                 "discountAmount"=>null,
                ],
                [
                "serviceTypeId" => null,
                "isFreeText" => true,
                "description"=>config('mock_data.voucherInfo.description'),
                "isFoc"=>false,
                "price"=>config('mock_data.voucherInfo.price'),
                "qty"=>config('mock_data.voucherInfo.qty'),
                "discountPercent"=>config('mock_data.voucherInfo.discountPercent'),
                "discountAmount"=>null,
                ],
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

    public function createOrder()
    {
        return Order::create([
            'order_code' => config('mock_data.orderCode'),
            'order_status' => config('mock_data.orderStatus.done'),
            'vendor_id' => $this->vendorInfo->id,
            'customer_id' => $this->customer->id,
            'service_category_id' => config('mock_data.ariconServiceId'),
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
}
