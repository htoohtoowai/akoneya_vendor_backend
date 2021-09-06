<?php

namespace Tests\Feature\PlumbingService;


use Tests\TestCase;
use App\Models\Order;
use App\Models\OrderVendor;
use App\Models\PlumbingService\PlumbingServiceOrderDetails;
use App\Models\Vendors\VendorAvaliableService;
use App\Models\Building;
use App\Models\Township;
use App\Models\Transaction;
use App\Models\Service\ServiceCategory;
use App\Models\Service\ServiceType;
use App\Models\Service\ServiceArea;
use App\Models\Service\ServicePrice;
use App\Models\Service\SubServiceCategory;

class CategoryListTest extends TestCase {
    
    public function setUp(): void
    {
        parent::setUp();
        $this->serviceCategory = $this->createServiceCategory();
        $this->zones = config('zones.zoneSelections');
        $this->subServiceCategory = $this->createPlumbingSubServiceCategory();
        $this->serviceType = $this->createPlumbingServiceType($this->serviceCategory->id, $this->subServiceCategory->id);
    }

    public function testCategoryListSuccessfully()
    {
        $this->createVendorAvaliableService($this->serviceCategory->id, $this->vendorInfo->id);
        $this->servicePrice = $this->createServicePrice($this->serviceType->service_category_id, $this->serviceType->id, $this->vendorInfo->id);
        
        $response = $this->get('/api/water-and-plumbing/service-types', $this->headers);
        $response->assertOk();
        $response->assertJson($this->successJson(
            [
                [
                    "id" => $this->subServiceCategory->id,
                    "name"=> config('mock_data.plumbingSubServiceCategory'),
                    "serviceType"=> [
                        [
                            "id" => $this->serviceType->id,
                            "name" => config('mock_data.plumbingServiceType'),
                            "price" => config('mock_data.plumbingServicePrice')
                        ]
                    ]
                ]
            ],
            $this->successStatusCode,
            $this->successMsg
        ));
    }

    public function createServiceCategory()
    {
        return ServiceCategory::create([
            'id'  => config('enums.serviceCategory.plumbing'),
            'name'  => config('mock_data.plumbingServiceCategory')
        ]);
    }

    public function createPlumbingSubServiceCategory()
    {
        return SubServiceCategory::create([
            'service_category_id' => $this->serviceCategory->id,
            'name' => config('mock_data.plumbingSubServiceCategory'),
            'price_unit' => config('mock_data.plumbingSubServiceType.priceUnit')
        ]);
    }

    public function createPlumbingServiceType($serviceId, $subServiceCatId)
    {
        return ServiceType::create([
            'service_category_id' => $serviceId,
            'service_name' => config('mock_data.plumbingServiceType'),
            'sub_service_category_id' => $subServiceCatId,
            'publish_status'    => config('enums.enablePublishStatus')
        ]);
    }

    public function createVendorAvaliableService($serviceCategoryId,$vendorId)
    {
        return VendorAvaliableService::create([
            'service_category_id' => $serviceCategoryId,
            'vendor_id'     => $vendorId,
        ]);
    }

    public function createServicePrice($serviceCatId, $serviceTypeId, $vendorId)
    {
        return ServicePrice::create([
            'service_category_id' => $serviceCatId,
            'service_type_id' => $serviceTypeId,
            'vendor_id' => $vendorId,
            'price' => config('mock_data.plumbingServicePrice'),
        ]);
    }
}