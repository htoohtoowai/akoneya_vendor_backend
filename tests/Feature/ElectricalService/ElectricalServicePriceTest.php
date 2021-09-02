<?php

namespace Tests\Feature\ElectricalService;

use App\Models\Service\ServicePrice;
use App\Models\Service\SubServiceCategory;
use Tests\TestCase;

class ElectricalServicePriceTest extends TestCase
{
    public function setUp(): void
    {
        parent::setUp();
        $this->subServiceCategory = $this->createSubServiceCategory();
        $this->serviceType = $this->createElectricalServiceType($this->subServiceCategory->id);
        $serviceCategory = $this->createServiceCategory();
        $this->createVendorAvailableService($this->vendorInfo->id, config('mock_data.electricalService'));
    }

    public function testCreateServicePriceSuccessfully()
    {
        $requestBody = [
            'subServiceCategoryId' => $this->subServiceCategory->id,
            'serviceTypeId' => $this->serviceType->id,
            'price' => config('mock_data.price'),
            ];
        $response = $this->json('POST', 'api/electrical-services/prices', $requestBody, $this->headers);
        $response->assertJson(
            $this->successJson(
                [
                    'id' => 1,
                    'vendorId' => $this->user->id,
                    'serviceCategory' => [
                        'name' => config('mock_data.electricalSubServiceType.name'),
                    ],
                    'serviceType' => [
                        'id' => $this->serviceType->id,
                        'name' => config('mock_data.electricalServiceTypeName'),
                    ],
                    'price' => config('mock_data.price'),
                ],
                $this->createStatusCode,
                $this->createSuccessMsg
            )
        );
    }

    public function testCreateServicePriceFailWhenSubServiceCategoryIdIsInvalid()
    {
        $requestBody = [
            'serviceTypeId' => $this->serviceType->id,
            'price' => config('mock_data.price'),
            ];
        $response = $this->json('POST', 'api/electrical-services/prices', $requestBody, $this->headers);
        $response->assertJson(
            $this->successJson(
                null,
                $this->badRequestStatusCode,
                config('mock_data.subServiceCategoryIdRequired')
            )
        );
    }

    public function testUpdateServicePriceSuccessfully()
    {
        $servicePrice = $this->createServicePrice();
        $requestBody = [
            'subServiceCategoryId' => $this->subServiceCategory->id,
            'serviceTypeId' => $this->serviceType->id,
            'price' => config('mock_data.price'),
        ];
        $response = $this->json('PUT', 'api/electrical-services/prices'.'/'.$servicePrice->id, $requestBody, $this->headers);
        $response->assertOk();
        $response->assertJson(
            $this->successJson(
                [
                    'id' => 1,
                    'vendorId' => $this->user->id,
                    'serviceCategory' => [
                        'name' => config('mock_data.electricalSubServiceType.name'),
                    ],
                    'serviceType' => [
                        'id' => $this->serviceType->id,
                        'name' => config('mock_data.electricalServiceTypeName'),
                    ],
                    'price' => config('mock_data.price'),
                ],
                $this->successStatusCode,
                $this->successMsg
            )
        );
    }

    public function testUpdateServicePriceFailWhenServiceTypeIdIsInvalid()
    {
        $servicePrice = $this->createServicePrice();
        $requestBody = [
            'subServiceCategoryId' => $this->subServiceCategory->id,
            'serviceTypeId' => 548792545,
            'price' => config('mock_data.price'),
        ];
        $response = $this->json('PUT', 'api/electrical-services/prices'.'/'.$servicePrice->id, $requestBody, $this->headers);
        $response->assertJson(
            $this->successJson(
                null,
                $this->badRequestStatusCode,
                config('mock_data.serviceTypeNotFoundMsg')
            )
        );
    }

    public function testDeleteServicePriceSuccessfully()
    {
        $servicePrice = $this->createServicePrice();
        $response = $this->json('DELETE', 'api/electrical-services/prices'.'/'.$servicePrice->id, [], $this->headers);
        $response->assertOk();
        $response->assertJson(
            $this->successJson(
                null,
                $this->successStatusCode,
                $this->successMsg
            )
        );
    }

    public function testDeleteServicePriceFailWhenServicePriceIdIsInvalid()
    {
        $servicePrice = $this->createServicePrice();
        $response = $this->json('DELETE', 'api/electrical-services/prices/56892346', [], $this->headers);
        $response->assertJson(
            $this->successJson(
                null,
                $this->badRequestStatusCode,
                config('mock_data.servicePriceNotFoundMsg')
            )
        );
    }

    public function testGetByIdServicePriceSuccessfully()
    {
        $this->createServicePrice();
        $response = $this->json('GET', 'api/electrical-services/prices?nextId=0', [], $this->headers);
        $response->assertJson(
            $this->successJson(
                [
                    'data' => [
                            [
                                'id' => 1,
                                'vendorId' => $this->user->id,
                                'serviceCategory' => [
                                    'name' => config('mock_data.electricalSubServiceType.name'),
                                ],
                                'serviceType' => [
                                    'id' => $this->serviceType->id,
                                    'name' => config('mock_data.electricalServiceTypeName'),
                                ],
                                'price' => config('mock_data.price'),
                            ],
                    ],
                    'pagination' => [
                        'nextId' => null,
                    ],
                ],
                $this->successStatusCode,
                $this->successMsg
            )
        );
    }

    public function createSubServiceCategory()
    {
        return SubServiceCategory::create([
            'name' => config('mock_data.electricalSubServiceType.name'),
            'service_category_id' => config('mock_data.electricalService'),
            'price_unit' => config('mock_data.electricalSubServiceType.priceUnit'),
        ]);
    }

    public function createServicePrice()
    {
        return ServicePrice::create(
            [
                'service_category_id' => config('mock_data.electricalService'),
                'service_type_id' => $this->serviceType->id,
                'vendor_id' => $this->user->id,
                'price' => config('mock_data.price'),
                'qty' => null,
                'unit' => null,
            ]
        );
    }
}
