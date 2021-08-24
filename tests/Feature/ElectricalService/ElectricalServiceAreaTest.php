<?php

namespace Tests\Feature\ElectricalService;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\Township;

class ElectricalServiceAreaTest extends TestCase
{
    public function setUp(): void
    {
        parent::setUp();
        $this->serviceCategory = $this->createServiceCategory();
    }

    public function testCreateServiceAreaSuccessfully()
    {
        $serviceCategoryId = config('mock_data.electricalService');
        $this->createVendorAvailableService($this->vendorInfo->id, $serviceCategoryId);
        $requestBody = [
            'zoneId' => config('mock_data.zoneId'),
            'townshipId' => config('mock_data.townshipId'),
            ];
        $response = $this->json('POST', 'api/electrical-services/areas', $requestBody, $this->headers);
        $response->assertJson(
            $this->successJson(
                null,
                $this->createStatusCode,
                $this->createSuccessMsg
            )
        );
    }

    public function testUpdateServiceAreaSuccessfully()
    {
        $serviceCategoryId = config('mock_data.electricalService');
        $this->createVendorAvailableService($this->vendorInfo->id, $serviceCategoryId);
        $serviceArea = $this->createServiceArea($serviceCategoryId);
        $townshipId = rand(config('mock_data.townshipRand.from'), config('mock_data.townshipRand.to'));
        $township = Township::find($townshipId);
        $requestBody = [
            'zoneId' => $township->zone_id,
            'townshipId' => $township->id,
            ];
        $response = $this->json('PUT', 'api/electrical-services/areas'.'/'.$serviceArea->id, $requestBody, $this->headers);
        $response->assertOk();
        $response->assertJson(
            $this->successJson(
                null,
                $this->successStatusCode,
                $this->updateSuccessMsg
            )
        );
    }

    public function testDeleteServiceAreaSuccessfully()
    {
        $serviceCategoryId = config('mock_data.electricalService');
        $this->createVendorAvailableService($this->vendorInfo->id, $serviceCategoryId);
        $serviceArea = $this->createServiceArea($serviceCategoryId);
        $response = $this->json('DELETE', 'api/electrical-services/areas'.'/'.$serviceArea->id, [], $this->headers);
        $response->assertOk();
        $response->assertJson(
            $this->successJson(
                null,
                $this->successStatusCode,
                $this->deletedMsg
            )
        );
    }

    public function testGetAreaByServiceCategoryIdSuccessfully()
    {
        $serviceCategoryId = config('mock_data.electricalService');
        $this->createVendorAvailableService($this->vendorInfo->id, $serviceCategoryId);
        $serviceArea = $this->createServiceArea($serviceCategoryId);
        $town = Township::find($serviceArea->township_id);
        $response = $this->json('GET', 'api/electrical-services/areas', [], $this->headers);
        $response->assertOk();
        $response->assertJson(
            $this->successJson(
                [
                    [
                        'id' => $serviceArea->id,
                        'zone' => [
                            'id' => $serviceArea->zone_id,
                            'name' => config('zones.zoneSelections.'.$serviceArea->zone_id.'.name'),
                        ],
                        'township' => [
                            'id' => $town->id,
                            'name' => $town->township_name,
                        ],
                    ],
                ],
                $this->successStatusCode,
                $this->successMsg
            )
        );
    }
}
