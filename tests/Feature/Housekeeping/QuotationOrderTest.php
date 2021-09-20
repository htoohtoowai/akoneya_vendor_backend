<?php

namespace Tests\Feature\Housekeeping;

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
use App\Models\HousekeepingService\HousekeepingServiceQuotationDetail;
use App\Models\Vendors\VendorAvaliableService;

class QuotationOrderTest extends TestCase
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
  
    
    public function createQuotation($orderId)
    {
        $quotation = Quotation::create([
            "vendor_id" => $this->user->id,
            "order_id" => $orderId,
            "quotation_code" => config("mock_data.airconOrderData.quotationCode"),
            "total" => config("mock_data.airconOrderData.price"),
            "net_amount" => config("mock_data.airconOrderData.price3"),
            "discount" => config('mock_data.voucherInfo.discountAmount'),
            "remark" => config('mock_data.remark'),
            "cover_letter" => config('mock_data.coverletter'),
            "status" => config('enums.quotation.acceptOperator')
        ]);
        $subServiceCategoryId =  $this->createHKCompanySubServiceCategory->id;

        $serviceTypeId = $this->createHKCompanyServiceType($subServiceCategoryId)->id;

        HousekeepingServiceQuotationDetail::create([
            "quotation_id" => $quotation->id,
            "service_type_id" =>  $serviceTypeId,
            'duration' => null,
            'square_feet' => config('mock_data.squareFeet'),
            'note' =>config('mock_data.note'),
            'price'=>config('mock_data.price') ,
            'total_price' => config('mock_data.totalPrice') ,
        ]);

        return $quotation;
    }


    public function createVendorAvaliableService($hkId, $order)
    {
        return VendorAvaliableService::create([
            'service_category_id' => $hkId,
            'vendor_id'     => $order->vendor_id,
        ]);
    }

    public function testQuotationListByOrderIdSuccessfully()
    {
        $order = $this->createHKCompanyOrder($this->hkId, $this->vendorInfo->id);
        $this->createVendorAvaliableService($this->vendorInfo->id, $order);
        $quotation = $this->createQuotation($order->id);
        $response = $this->json('GET', "api/housekeeping/orders/$order->id/quotations", [], $this->headers);
        $response->assertJson(
            $this->successJson(
                [
                    [
                    "id"=>  $quotation->id,
                    "code"=> config("mock_data.airconOrderData.quotationCode"),
                    "discount"=> config('mock_data.voucherInfo.discountAmount'),
                    "total"=> config("mock_data.airconOrderData.price"),
                    "netAmount"=> config("mock_data.airconOrderData.price3"),
                    "status"=>config('enums.quotation.acceptOperator'),
                    "isRead"=> 0,
                    "createdAt"=> strTo24hrFormat($quotation->created_at),
                    "updatedAt"=> strTo24hrFormat($quotation->updated_at),
                    ]
                ],
                $this->successStatusCode,
                $this->successMsg
            )
        );
    }

    public function testQuotationDetailsSuccessfully()
    {
        $order = $this->createHKCompanyOrder($this->hkId, $this->vendorInfo->id);
        $this->createVendorAvaliableService($this->vendorInfo->id, $order);
        $quotation = $this->createQuotation($order->id);
        $response = $this->json('GET', "api/housekeeping/quotations/$quotation->id", [], $this->headers);
        $response->assertJson(
            $this->successJson(
                [
                    "id"=>  1,
                    "code"=> config("mock_data.airconOrderData.quotationCode"),
                    "discount"=> config('mock_data.voucherInfo.discountAmount'),
                    "total"=> config("mock_data.airconOrderData.price"),
                    "netAmount"=> config("mock_data.airconOrderData.price3"),
                    "status"=>config('enums.quotation.acceptOperator'),
                    "isRead"=> 0,
                    "createdAt"=> strTo24hrFormat($quotation->created_at),
                    "updatedAt"=> strTo24hrFormat($quotation->updated_at),
                    "details"=>[
                        [
                            "id"=>$quotation->id,
                            "serviceTypeName"=> config('mock_data.hkCompanySubServiceType.serviceName'),
                            "duration"=> null,
                            'note' =>config('mock_data.note'),
                            "totalPrice"=> config('mock_data.totalPrice')
                        ]
                    ]
                ],
                $this->successStatusCode,
                $this->successMsg
            )
        );
    }
}
