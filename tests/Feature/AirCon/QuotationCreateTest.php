<?php

namespace Tests\Feature\AirCon;

use App\Models\Aircon\AirconQuotationDetail;
use App\Models\Building;
use App\Models\Order;
use App\Models\OrderVendor;
use App\Models\Quotation;
use App\Models\Service\ServiceType;
use App\Models\Service\SubServiceCategory;
use Tests\TestCase;

class QuotationCreateTest extends TestCase
{

    public function setUp(): void
    {
        parent::setUp();
        $this->airConServiceCategory = config('enums.serviceCategory.aircon');
        $this->building = $this->createBuildingType();
        $this->subServiceCat = $this->createSubServiceCategory($this->airConServiceCategory);
        $this->serviceType = $this->createServiceType($this->airConServiceCategory, config('mock_data.airconOrderData.serviceType'));
        $this->serviceTypeTwo = $this->createServiceType($this->airConServiceCategory, config('mock_data.airconOrderData.serviceTypeTwo'));
    }


    public function testCreateQuotationSuccess()
    {
        $order = $this->createOrder($this->airConServiceCategory, $this->vendorInfo->id);
        $this->createSurveyOrderVendor($order->id,$this->vendorInfo->id);
        $requestBody = [
            "discount" => config('mock_data.voucherInfo.discountAmount'),
            "remark" => config('mock_data.remark'),
            "cover_letter" => config('mock_data.coverletter'),
            "is_recreate" => false,
            "details" => [
                [
                    "service_type_id" => $this->serviceType->id,
                    "description" => config("mock_data.airconOrderData.note"),
                    "quantity" => config("mock_data.airconOrderData.quantity"),
                    "price" => config("mock_data.airconOrderData.price"),
                    "discount_percent" => config("mock_data.airconOrderData.discountPercent"),
                    "discount_amount" => config("mock_data.airconOrderData.discountAmount"),
                    "aircon_type_id" => config("mock_data.airconOrderData.airconTypeId"),
                    "aircon_power_id" => config("mock_data.airconOrderData.airconPowerId"),
                    "is_free_text" => true
                ],
                [
                    "service_type_id" => $this->serviceTypeTwo->id,
                    "quantity" => config("mock_data.airconOrderData.quantity"),
                    "price" => config("mock_data.airconOrderData.price"),
                    "discount_percent" => config("mock_data.airconOrderData.discountPercent"),
                    "discount_amount" => config("mock_data.airconOrderData.discountAmount"),
                    "aircon_type_id" => config("mock_data.airconOrderData.airconTypeId"),
                    "aircon_power_id" => config("mock_data.airconOrderData.airconPowerId"),
                    "is_free_text" => false
                ]
            ]
        ];
        $response = $this->json('POST', "api/airConServices/orders/$order->id/quotations/create",  $requestBody, $this->headers);
        $response->assertJson(
            $this->successJson(
                null,
                $this->createStatusCode,
                $this->createSuccessMsg
            )
        );
    }

    public function testReCreateQuotationSuccess()
    {
        $order = $this->createOrder($this->airConServiceCategory, $this->vendorInfo->id);
        $this->createQuotation($order->id);
        $this->createSurveyOrderVendor($order->id,$this->vendorInfo->id);
        $requestBody = [
            "discount" => config('mock_data.voucherInfo.discountAmount'),
            "remark" => config('mock_data.remark'),
            "cover_letter" => config('mock_data.coverletter'),
            "is_recreate" => true,
            "details" => [
                [
                    "service_type_id" => $this->serviceType->id,
                    "description" => config("mock_data.airconOrderData.note"),
                    "quantity" => config("mock_data.airconOrderData.quantity"),
                    "price" => config("mock_data.airconOrderData.price2"),
                    "discount_percent" => config("mock_data.airconOrderData.discountPercent"),
                    "discount_amount" => config("mock_data.airconOrderData.discountAmount"),
                    "aircon_type_id" => config("mock_data.airconOrderData.airconTypeId"),
                    "aircon_power_id" => config("mock_data.airconOrderData.airconPowerId"),
                    "is_free_text" => true
                ],
                [
                    "service_type_id" => $this->serviceTypeTwo->id,
                    "quantity" => config("mock_data.airconOrderData.quantity"),
                    "price" => config("mock_data.airconOrderData.price2"),
                    "discount_percent" => config("mock_data.airconOrderData.discountPercent"),
                    "discount_amount" => config("mock_data.airconOrderData.discountAmount"),
                    "aircon_type_id" => config("mock_data.airconOrderData.airconTypeId"),
                    "aircon_power_id" => config("mock_data.airconOrderData.airconPowerId"),
                    "is_free_text" => false
                ]
            ]
        ];

        $response = $this->json('POST', "api/airConServices/orders/$order->id/quotations/create",  $requestBody, $this->headers);
        $response->assertJson(
            $this->successJson(
                null,
                $this->createStatusCode,
                $this->createSuccessMsg
            )
        );
    }

    private function createOrder($serviceCatId, $vendorId)
    {
        return Order::create([
            'order_code' => $vendorId == 0 ? config('mock_data.orderCode') : config('mock_data.electricalOrderData.orderCode'),
            'vendor_id' => $vendorId,
            'customer_id' => $this->user->id,
            'service_category_id' => $serviceCatId,
            'desire_date' => config('mock_data.desireDate'),
            'desire_time' => config('mock_data.desireTime'),
            'order_status' => $vendorId == 0 ? config('enums.orderStatus.pending') : config('enums.orderStatus.inProgress'),
            'phone' => config('mock_data.phone'),
            'address' => config('mock_data.address'),
            'zone_id' => config('mock_data.zoneId'),
            'township_id' => config('mock_data.townshipId'),
            'point' => config('mock_data.point'),
            'reward_point' => config('mock_data.point'),
            'total_price' => config('mock_data.electricalOrderData.price') * config('mock_data.electricalOrderData.quantity'),
            'address_latitude' => config('mock_data.latitude'),
            'address_longitude' => config('mock_data.longitude'),
            'survey_status' => config('enums.survey.pending')
        ]);
    }

    public function createServiceType($serviceCatId, $serviceName)
    {
        return ServiceType::create([
            'service_category_id' => $serviceCatId,
            'service_name' => $serviceName,
            'sub_service_category_id' => $this->subServiceCat->id,
            'item_type' => config('mock_data.itemType'),
            'publish_status' => config('mock_data.enablePublishStatus'),
        ]);
    }

    public function createSubServiceCategory($serviceCatId)
    {
        return SubServiceCategory::create([
            'name' => config('mock_data.electricalOrderData.subServiceCategory'),
            'service_category_id' => $serviceCatId,
            'price_unit' => config('mock_data.electricalOrderData.priceUnit'),
        ]);
    }

    public function createBuildingType()
    {
        return Building::create([
            'name' => config('mock_data.electricalOrderData.building')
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
            "status" => config('enums.quotation.rejectCustomer')
        ]);

        AirconQuotationDetail::create([
            "quotation_id" => $quotation->id,
            "service_type_id" => $this->serviceType->id,
            "description" => config("mock_data.airconOrderData.note"),
            "quantity" => config("mock_data.airconOrderData.quantity"),
            "price" => config("mock_data.airconOrderData.price2"),
            "discount_percent" => config("mock_data.airconOrderData.discountPercent"),
            "discount_amount" => config("mock_data.airconOrderData.discountAmount"),
            "aircon_type_id" => config("mock_data.airconOrderData.airconTypeId"),
            "aircon_power_id" => config("mock_data.airconOrderData.airconPowerId"),
            "is_free_text" => true,
            "line_total" => config("mock_data.airconOrderData.price3")
        ]);
    }

    private function createSurveyOrderVendor($orderId , $vendorId)
    {
        OrderVendor::create(['order_id' => $orderId , 'vendor_id' => $vendorId , 'service_category_id' => $this->airConServiceCategory]);
    }
}
