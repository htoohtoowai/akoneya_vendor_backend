<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\Service\ServiceCategory;
use App\Models\Service\ServicePrice;

class ServicePriceTest extends TestCase
{
    private $servicePrice;
    public function setUp(): void
    {
        parent::setUp();
        $this->serviceType = $this->createHKCompanyServiceType(config('mock_data.serviceCategory.housekeeping'));
        $serviceCategory = $this->createServiceCategory();
        $this->createVendorAvailableService($this->vendorInfo->id, config('mock_data.serviceCategory.housekeeping'));
    }

    public function testCreateServicePriceSuccessfully()
    {
        $requestBody = [
            "serviceTypeId"=>$this->serviceType->id,
            "price"=> config('mock_data.price'),
            ];
        $response = $this->json('POST', 'api/services/'.config('mock_data.serviceCategory.housekeeping').'/prices', $requestBody, $this->headers);
        $response->assertJson(
            $this->successJson(
                [
                    "id"=>1,
                    "vendorId"=>$this->user->id,
                    "serviceCategory"=>[
                        "id"=> config('mock_data.serviceCategory.housekeeping'),
                        "name"=> config('mock_data.hkServiceName')
                    ],
                    "serviceType"=>[
                        "id"=> $this->serviceType->id,
                        "name"=> $this->serviceType->service_name
                    ],
                    "price"=>config('mock_data.price')
                ],
                $this->createStatusCode,
                $this->createSuccessMsg
            )
        );
    }

    public function testUpdateServicePriceSuccessfully()
    {
        $servicePrice = $this->createServicePrice();
        $requestBody = [
            "serviceTypeId"=>$this->serviceType->id,
            "price"=> config('mock_data.price'),
            ];
        $response = $this->json('PUT', 'api/services/'.config('mock_data.serviceCategory.housekeeping').'/prices'.'/'.$servicePrice->id, $requestBody, $this->headers);
        $response->assertOk();
        $response->assertJson(
            $this->successJson(
                [
                    "id"=>1,
                    "vendorId"=>$this->user->id,
                    "serviceCategory"=>[
                        "id"=> config('mock_data.serviceCategory.housekeeping'),
                        "name"=> config('mock_data.hkServiceName')
                    ],
                    "serviceType"=>[
                        "id"=> $this->serviceType->id,
                        "name"=> $this->serviceType->service_name
                    ],
                    "price"=>config('mock_data.price')
                ],
                $this->successStatusCode,
                $this->successMsg
            )
        );
    }

    public function testDeleteServicePriceSuccessfully()
    {
        $servicePrice = $this->createServicePrice();
        $response = $this->json('DELETE', 'api/services/'.config('mock_data.serviceCategory.housekeeping').'/prices'.'/'.$servicePrice->id, [], $this->headers);
        $response->assertOk();
        $response->assertJson(
            $this->successJson(
                null,
                $this->successStatusCode,
                $this->successMsg
            )
        );
    }

    public function testGetByIdServicePriceSuccessfully()
    {
        $this->createServicePrice();
        $response = $this->json('GET', 'api/services/'.config('mock_data.serviceCategory.housekeeping').'/prices?nextId=0', [], $this->headers);
        $response->assertJson(
            $this->successJson(
                [
                    "data"=>[
                            [
                                "id"=>1,
                                "vendorId"=>$this->user->id,
                                "serviceCategory"=>[
                                    "id"=> config('mock_data.serviceCategory.housekeeping'),
                                    "name"=> config('mock_data.hkServiceName')
                                ],
                                "serviceType"=>[
                                    "id"=> $this->serviceType->id,
                                    "name"=> $this->serviceType->service_name
                                ],
                                "price"=>config('mock_data.price')
                            ]
                    ],
                    "pagination"=>[
                        "nextId"=> null
                    ]
                ],
                $this->successStatusCode,
                $this->successMsg
            )
        );
    }

    public function createServicePrice()
    {
        return  ServicePrice::create(
            [
                "service_category_id" => config('mock_data.serviceCategory.housekeeping'),
                "service_type_id" => $this->serviceType->id,
                "vendor_id"=> $this->user->id,
                "price" => config('mock_data.price'),
                "qty" => null,
                "unit" => null
            ]
        );
    }
}
