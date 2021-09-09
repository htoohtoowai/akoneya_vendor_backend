<?php

namespace Tests\Feature\AirCon;

use App\Models\Building;
use App\Models\Order;
use App\Models\Service\ServiceType;
use App\Models\Service\SubServiceCategory;
use Tests\TestCase;

class QuotationCreateTest extends TestCase
{
    
    public function setUp(): void
    {
        parent::setUp();
        $this->airConServiceCategory = config('enums.serviceCategory.aircon');

        // $this->order = $this->createOrder($this->serviceCatId, 0);
        $this->building = $this->createBuildingType();
        $this->subServiceCat = $this->createSubServiceCategory($this->airConServiceCategory);
        $this->serviceType = $this->createServiceType($this->airConServiceCategory, config('mock_data.airconOrderData.serviceType'));
        $this->serviceTypeTwo = $this->createServiceType($this->airConServiceCategory, config('mock_data.airconOrderData.serviceTypeTwo'));
        // $this->orderDetails = $this->createOrderDetails();
    }


    public function testCreateQuotationSuccess()
    {
        $order = $this->createOrder($this->airConServiceCategory,$this->vendorInfo->id);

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
                    "price" => config("mock_data.airconOrderData.10000"),
                    "is_free_test" => true
                ],
                [
                    "service_type_id" => $this->serviceTypeTwo->id,
                    "quantity" => config("mock_data.airconOrderData.quantity"),
                    "price" => config("mock_data.airconOrderData.10000"),
                    "is_free_test" => false
                ]
            ]
        ];

        $response = $this->json('POST', `api/electrical-services/areas/{$order->id}`, $requestBody, $this->headers);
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

}
