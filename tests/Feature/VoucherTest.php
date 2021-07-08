<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\Order;
use App\Models\Vouchers\VoucherMaster;
use App\Models\Vouchers\VoucherDetail;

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

    public function testVoucherDetailSuccessfully()
    {
        $voucherDetails = VoucherDetail::where('voucher_master_id', $this->voucher->id)->get();
        $voucherDetailsArr =[];
        foreach ($voucherDetails as $key=> $value) {
            $voucherDetailsArr[$key]['id'] = $value->id;
            $voucherDetailsArr[$key]['serviceTypeId'] = $value->service_type_id;
            $voucherDetailsArr[$key]['serviceName'] = $value->service_name;
            $voucherDetailsArr[$key]['price'] = $value->price;
            $voucherDetailsArr[$key]['qty'] = $value->qty;
            $voucherDetailsArr[$key]['discountPercent'] = $value->discount_percent;
            $voucherDetailsArr[$key]['discountAmount'] = $value->discount_amount;
            $voucherDetailsArr[$key]['lineTotal'] = $value->line_total;
            $voucherDetailsArr[$key]['description'] = $value->description;
            $voucherDetailsArr[$key]['isFreeText'] = (bool)$value->free_test;
            $voucherDetailsArr[$key]['isFoc'] = (bool)$value->foc;
        }
        $response = $this->json('GET', 'api/voucher/'.$this->voucher->id, [], $this->headers);
        $response->assertOk();
        $response->assertJson(
            $this->successJson(
                [
                    'id'=> $this->voucher->id,
                    'order_id'=> $this->order->id,
                    'code'=> $this->voucher->voucher_code,
                    'vendorName' =>$this->user->name,
                    'customerName' => $this->createPersonalInfo->name,
                    'totalPrice'=> $this->voucher->total_price,
                    'discountPercent' => $this->voucher->discount_percent,
                    'discountAmount' => $this->voucher->discount_amount,
                    'netAmount'=>  $this->voucher->net_amount,
                    'status' => $this->voucher->status,
                    'date' => date('Y-m-d H:i:s', strtotime($this->voucher->date)),
                    'remark' => $this->voucher->remark,
                    'sign' => $this->voucher->sign,
                    'voucherDetails'=>$voucherDetailsArr
                ],
                $this->successStatusCode,
                $this->successMsg
            )
        );
    }
}
