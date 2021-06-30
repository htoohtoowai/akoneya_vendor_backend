<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\Township;
use App\Models\Service\ServiceArea;

class ServiceAreaTest extends TestCase
{
    public function setUp(): void
    {
        parent::setUp();
        $this->serviceCategory = $this->createServiceCategory();
    }

    public function testCreateServiceAreaSuccessfully()
    {
        $serviceCategoryId = rand(config('mock_data.serviceRand.from'), config('mock_data.serviceRand.to'));
        $this->createVendorAvailableService($this->vendorInfo->id, $serviceCategoryId);
        $requestBody = [
            "zoneId"=>config('mock_data.zoneId'),
            "townshipId"=> config('mock_data.townshipId'),
            ];
        $response = $this->json('POST', 'api/services/'.$serviceCategoryId.'/areas', $requestBody, $this->headers);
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
        $serviceCategoryId = rand(config('mock_data.serviceRand.from'), config('mock_data.serviceRand.to'));
        $this->createVendorAvailableService($this->vendorInfo->id, $serviceCategoryId);
        $serviceArea = $this->createServiceArea($serviceCategoryId);
        $townshipId = rand(config('mock_data.townshipRand.from'), config('mock_data.townshipRand.to'));
        $township = Township::find($townshipId);
        $requestBody = [
            "zoneId"=>$township->zone_id,
            "townshipId"=>$township->id,
            ];
        $response = $this->json('PUT', 'api/services/'.$serviceCategoryId.'/areas'.'/'.$serviceArea->id, $requestBody, $this->headers);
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
        $serviceCategoryId = rand(config('mock_data.serviceRand.from'), config('mock_data.serviceRand.to'));
        $this->createVendorAvailableService($this->vendorInfo->id, $serviceCategoryId);
        $serviceArea = $this->createServiceArea($serviceCategoryId);
        $response = $this->json('DELETE', 'api/services/'.$serviceCategoryId.'/areas'.'/'.$serviceArea->id, [], $this->headers);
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
        $serviceCategoryId = rand(config('mock_data.serviceRand.from'), config('mock_data.serviceRand.to'));
        $this->createVendorAvailableService($this->vendorInfo->id, $serviceCategoryId);
        $serviceArea = $this->createServiceArea($serviceCategoryId);
        $town = Township::find($serviceArea->township_id);
        $response = $this->json('GET', 'api/services/'.$serviceCategoryId.'/areas?nextId=0', [], $this->headers);
        $response->dump();
        dd([
            'id' => $serviceArea->id,
            'zone' => [
                'id'=> $serviceArea->zone_id,
                'name'=>config('zones.zoneSelections.'.$serviceArea->zone_id.'.name')
            ],
            'township' => [
                'id'=> $town->id,
                'name'=>$town->township_name
            ]
        ]);
        $response->assertOk();
        $response->assertJson(
            $this->successJson(
                [
                    [
                        'id' => $serviceArea->id,
                        'zone' => [
                            'id'=> $serviceArea->zone_id,
                            'name'=>config('zones.zoneSelections.'.$serviceArea->zone_id.'.name')
                        ],
                        'township' => [
                            'id'=> $town->id,
                            'name'=>$town->township_name
                        ]
                    ],
                ],
                $this->successStatusCode,
                $this->successMsg
            )
        );
    }
}
