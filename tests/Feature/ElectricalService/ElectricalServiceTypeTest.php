<?php

namespace Tests\Feature\ElectricalService;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\Service\ServicePrice;
use App\Models\Service\ServiceType;
use App\Models\Service\SubServiceCategory;

class ElectricalServiceTypeTest extends TestCase
{
    public function setUp(): void
    {
        parent::setUp();
        $this->electricalServiceId = config('enums.serviceCategory.electrical');
    }

    public function testGetElectricalServiceTypeListSuccessfully()
    {
        $this->createVendorAvailableService($this->vendorInfo->id,$this->electricalServiceId);

        $subserviceCategory = $this->createSubServiceCategory();
 
        $serviceType = $this->createServiceType($subserviceCategory->id);

        $this->createServicePrice($serviceType->id, $this->vendorInfo->id);

        $response = $this->get('api/electrical-services/service-types', $this->headers);

        $response->assertOk(); 

        $response->assertJson($this->successJson(
            [
                [
                    "id" => $subserviceCategory->id,
                    "name"=> config('mock_data.electricalSubServiceCategory.name'),
                    "serviceType"=> [
                        [
                            "id" => $serviceType->id,
                            "name" => config('mock_data.electricalServiceTypeName'),
                            "price" => config('mock_data.price')
                        ]
                    ]
                ]
            ],
            $this->successStatusCode,
            $this->successMsg
        ));
    }

    public function createServiceType($subServiceCategoryId)
    {
        return ServiceType::create([
            'service_category_id' => $this->electricalServiceId,
            'service_name' => config('mock_data.electricalServiceTypeName'),
            'sub_service_category_id' => $subServiceCategoryId,
            'publish_status'    => config('enums.enablePublishStatus')
        ]);
    }

    public function createSubServiceCategory()
    {
        return SubServiceCategory::create([
            'name' => config('mock_data.electricalSubServiceCategory.name'),
            'service_category_id' => $this->electricalServiceId,
            'price_unit' => config('mock_data.electricalSubServiceCategory.priceUnit'),
        ]);
    }

    public function createServicePrice($serviceTypeId,$vendorId)
    {
        return ServicePrice::create([
            "service_category_id" => $this->electricalServiceId,
            "service_type_id" => $serviceTypeId,
            "vendor_id"=> $vendorId,
            "price" => config('mock_data.price'),
            "qty" => null,
            "unit" => null
        ]);
    }
}
