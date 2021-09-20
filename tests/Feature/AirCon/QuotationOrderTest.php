<?php

namespace Tests\Feature\AirCon;

use App\Models\Aircon\AirconPower;
use App\Models\Aircon\AirconQuotationDetail;
use App\Models\Aircon\AirconType;
use App\Models\Aircon\SurveyInformation;
use App\Models\Building;
use App\Models\Order;
use App\Models\Quotation;
use App\Models\Service\ServiceType;
use App\Models\Service\SubServiceCategory;
use App\Models\SurveyOrderVendor;
use App\Models\Vendors\VendorAvaliableService;
use Tests\TestCase;
use App\Models\OrderVendor;

class QuotationOrderTest extends TestCase
{
    public function setUp(): void
    {
        parent::setUp();
        $this->airConServiceCategory = config('enums.serviceCategory.aircon');
        $this->building = $this->createBuildingType();
        $this->subServiceCat = $this->createSubServiceCategory($this->airConServiceCategory);
        $this->serviceType = $this->createServiceType($this->airConServiceCategory, config('mock_data.airconOrderData.serviceType'));
        $this->serviceTypeTwo = $this->createServiceType($this->airConServiceCategory, config('mock_data.airconOrderData.serviceTypeTwo'));
        $this->airconType = $this->createAirconType();
        $this->airconPower = $this->createAirconPower();
    }

    public function testAcceptQuotationSuccess()
    {
        $order = $this->createOrder($this->airConServiceCategory, $this->vendorInfo->id);
        $quotation = $this->createQuotation($order->id, 'pending');

        $response = $this->json('PUT', "api/aircon-services/orders/$order->id/quotations/$quotation->id/accept", [], $this->headers);
        $response->assertJson(
            $this->successJson(
                null,
                $this->successStatusCode,
                $this->successMsg
            )
        );
    }

    public function testSurveyInformationSuccess()
    {
        $order = $this->createOrder($this->airConServiceCategory, $this->vendorInfo->id);
        $this->createSurveyInformations($order->id);

        $response = $this->get("api/aircon-services/orders/$order->id/survey-informations", $this->headers);
        $response->assertOk();
        $response->assertJson($this->successJson(
            [
                'data' => [
                    [
                        "id" => $order->id,
                        "serviceTypeId" => config('mock_data.serviceCategory.aircon'),
                        "serviceName" => "Aircon installing",
                        "qty" => 1,
                        "airconTypeId" => $this->airconType->id,
                        "airconTypeName" => $this->airconType->name,
                        "airconPowerId" => $this->airconPower->id,
                        "airconPowerName" => $this->airconPower->name,
                        "description" => config('mock_data.coverletter'),
                        "isFreeText" => true,
                        "remark" => config('mock_data.remark')
                    ],
                ],
                'pagination' => [
                    'nextId' => null,
                ],

            ],
            $this->successStatusCode,
            $this->successMsg
        ));
    }

    public function testConfirmOrderSuccess()
    {
        $order = $this->createOrder($this->airConServiceCategory);
        $this->createQuotation($order->id);

        $data = [
            "orderId" => $order->id,
            "arrivalTime" => config('mock_data.eta'),
            "manPower" => config('mock_data.manPower'),
            "vehicle" => config('mock_data.vehicle'),
            "estDuration" => config('mock_data.estDuration')
        ];

        $response = $this->json('POST', "api/aircon-services/orders/confirm", $data, $this->headers);
        $response->assertJson(
            $this->successJson(
                null,
                $this->successStatusCode,
                $this->successMsg
            )
        );
    }

    public function testSurveyListSuccess()
    {
        $order = $this->createOrder($this->airConServiceCategory);
        $this->createOrderVendor($this->vendorInfo->id,$order->id);
        $this->createSurveyInformations($order->id);

        $response = $this->json('GET', 'api/aircon-services/survey-list', [], $this->headers);
        $response->assertOk();
        $response->assertJson($this->successJson(
            [
                'data' => [
                    [
                        "orderId" => config('mock_data.ariconOrderData.orderId'),
                        "orderNumber" => config('mock_data.ariconOrderData.orderCode'),
                        "orderDate" => date('M j Y',config('mock_data.desireDate')),
                        "numberOfSurveys" => config('mock_data.ariconOrderData.numberOfSurveys')
                    ]
                ],
                'pagination' => [
                    'nextId' => null,
                ],
            ],
            $this->successStatusCode,
            $this->successMsg
        ));
    }

    private function createOrder($serviceCatId, $vendorId = 0)
    {
        return Order::create([
            'order_code' => config('mock_data.airconOrderData.orderCode'),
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
            'total_price' => config('mock_data.airconOrderData.price') * config('mock_data.airconOrderData.quantity'),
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

    public function createAirconType()
    {
        return AirconType::create(
            ['name' => config('mock_data.airconOrderData.airconTypeName')]
        );
    }

    public function createAirconPower()
    {
        return AirconPower::create(
            ['name' => config('mock_data.airconOrderData.airconPowerName')]
        );
    }

    public function createQuotation($orderId, $status = 'done')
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
            "status" => $status == 'done' ? config('enums.quotation.acceptVendor') : config('enums.quotation.acceptOperator')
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

        return $quotation;
    }

    public function createSurveyInformations($orderId)
    {
        SurveyInformation::create([
            'order_id' => $orderId,
            'service_type_id' => $this->airConServiceCategory,
            'aircon_type_id' => $this->airconType->id,
            'aircon_power_id' => $this->airconPower->id,
            'description' => config('mock_data.coverletter'),
            'quantity' => config("mock_data.airconOrderData.quantity"),
            'is_free_text' => true,
            'remark' => config('mock_data.remark'),
        ]);
    }

    public function createVendorAvaliableService($ariconServiceId, $order)
    {
        return VendorAvaliableService::create([
            'service_category_id' => $ariconServiceId,
            'vendor_id'     => $order->vendor_id,
        ]);
    }
    public function createOrderVendor($vendorInfoId, $orderId)
    {
        return OrderVendor::create([
            'order_id' =>$orderId,
            'vendor_id'     => $vendorInfoId,
            'service_category_id' => $this->airConServiceCategory
        ]);
    }
    public function testQuotationListByOrderIdSuccessfully()
    {
        $order = $this->createOrder($this->airConServiceCategory, $this->vendorInfo->id);
        $this->createVendorAvaliableService($this->vendorInfo->id, $order);
        $this->createOrderVendor($this->vendorInfo->id, $order->id);
        $quotation = $this->createQuotation($order->id);
        $response = $this->json('GET', "api/aircon-services/orders/$order->id/quotations", [], $this->headers);
        $response->assertJson(
            $this->successJson(
                [
                    [
                    "id"=>  $quotation->id,
                    "code"=> config("mock_data.airconOrderData.quotationCode"),
                    "discount"=> config('mock_data.voucherInfo.discountAmount'),
                    "total"=> config("mock_data.airconOrderData.price"),
                    "netAmount"=> config("mock_data.airconOrderData.price3"),
                    "status" => config('enums.quotation.acceptVendor') ,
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
        $order = $this->createOrder($this->airConServiceCategory, $this->vendorInfo->id);
        $this->createVendorAvaliableService($this->vendorInfo->id, $order);
        $this->createOrderVendor($this->vendorInfo->id, $order->id);
        $quotation = $this->createQuotation($order->id);
        $response = $this->json('GET', "api/aircon-services/quotations/$order->id", [], $this->headers);
        $response->assertJson(
            $this->successJson(
                [
                    "id"=>  1,
                    "code"=> config("mock_data.airconOrderData.quotationCode"),
                    "discount"=> config('mock_data.voucherInfo.discountAmount'),
                    "total"=> config("mock_data.airconOrderData.price"),
                    "netAmount"=> config("mock_data.airconOrderData.price3"),
                    "status" => config('enums.quotation.acceptVendor') ,
                    "isRead"=> 0,
                    "createdAt"=> strTo24hrFormat($quotation->created_at),
                    "updatedAt"=> strTo24hrFormat($quotation->updated_at),
                    "details"=>[
                        [
                            "id" => $quotation->id,
                            "serviceTypeId" => $this->serviceType->id,
                            "serviceName" => config('mock_data.airconOrderData.serviceType'),
                            "price" => config("mock_data.airconOrderData.price2"),
                            "qty" => config("mock_data.airconOrderData.quantity"),
                            "discountPercent" => config("mock_data.airconOrderData.discountPercent"),
                            "discountAmount" => config("mock_data.airconOrderData.discountAmount"),
                            "lineTotal" => config("mock_data.airconOrderData.price3"),
                            "description" =>  config("mock_data.airconOrderData.note"),
                            "isFreeText" => true
                        ]
                    ]
                ],
                $this->successStatusCode,
                $this->successMsg
            )
        );
    }
}
