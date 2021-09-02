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

class ServicePriceTest extends TestCase {
    
    public function setUp(): void
    {
        parent::setUp();
        $this->serviceCategory = $this->createServiceCategory();
        $this->zones = config('zones.zoneSelections');
        $this->subServiceCategory = $this->createPlumbingSubServiceCategory();
        $this->serviceType = $this->createPlumbingServiceType($this->serviceCategory->id, $this->subServiceCategory->id);
    }

    public function testServicePriceListSuccessfully()
    {
        $this->servicePrice = $this->createServicePrice($this->serviceType->service_category_id, $this->serviceType->id, $this->vendorInfo->id);
        
        $response = $this->get('/api/water-and-plumbing/service-price', $this->headers);
        $response->assertOk();
        $response->assertJson($this->successJson(
            [
                "data" => [
                    [
                        "id"    => $this->servicePrice->id,
                        "vendorId"  => $this->vendorInfo->id,
                        "serviceCategory"   => [
                            "id"    => $this->serviceCategory->id,
                            "name"  => config('mock_data.plumbingServiceCategory')
                        ],
                        "serviceType"   => [
                            "id"    => $this->serviceType->id,
                            "name"  => config('mock_data.plumbingServiceCategoryName')
                        ],
                        "price"     => config('mock_data.plumbingServicePrice')
                    ]
                ]
            ],
            $this->successStatusCode,
            $this->successMsg
        ));
    }

    public function testCreateServicePriceSuccessfully()
    {
        $this->createVendorAvaliableService($this->serviceCategory->id, $this->vendorInfo->id);
        $requestBody = [
            "subServiceCategoryId"  => $this->subServiceCategory->id,
            "serviceTypeId"=>$this->serviceType->id,
            "price"=> config('mock_data.price'),
        ];
        $response = $this->json('POST', 'api/water-and-plumbing/service-price', $requestBody, $this->headers);
        $response->assertJson($this->successJson([],$this->createStatusCode,$this->createSuccessMsg));
    }
    
    public function testServicePriceAlreadyExist()
    {
        $this->servicePrice = $this->createServicePrice($this->serviceType->service_category_id, $this->serviceType->id, $this->vendorInfo->id);
        $this->createVendorAvaliableService($this->serviceCategory->id, $this->vendorInfo->id);
        $requestBody = [
            "subServiceCategoryId"  => $this->subServiceCategory->id,
            "serviceTypeId"=>$this->serviceType->id,
            "price"=> config('mock_data.price'),
        ];
        $response = $this->json('POST', 'api/water-and-plumbing/service-price', $requestBody, $this->headers);
        $response->assertJson($this->successJson([],config('http_status.badRequest'),trans('message.alreadyExistServicePrice')));
    }
    
    public function testServiceTypeNotFound()
    {
        $this->servicePrice = $this->createServicePrice($this->serviceType->service_category_id, $this->serviceType->id, $this->vendorInfo->id);
        $this->createVendorAvaliableService($this->serviceCategory->id, $this->vendorInfo->id);
        $requestBody = [
            "subServiceCategoryId"  => $this->subServiceCategory->id,
            "serviceTypeId"=>5,
            "price"=> config('mock_data.price'),
        ];
        $response = $this->json('POST', 'api/water-and-plumbing/service-price', $requestBody, $this->headers);
        $response->assertJson($this->successJson([],config('http_status.badRequest'),trans('message.serviceTypeNotFound')));
    }
    
    public function testServiceCategoryNotFound()
    {
        $this->servicePrice = $this->createServicePrice($this->serviceType->service_category_id, $this->serviceType->id, $this->vendorInfo->id);
        $this->createVendorAvaliableService($this->serviceCategory->id, $this->vendorInfo->id);
        $requestBody = [
            "subServiceCategoryId"  => 5,
            "serviceTypeId"=>$this->serviceType->id,
            "price"=> config('mock_data.price'),
        ];
        $response = $this->json('POST', 'api/water-and-plumbing/service-price', $requestBody, $this->headers);
        $response->assertJson($this->successJson([],config('http_status.badRequest'),trans('message.serviceCategoryNotFound')));
    }
    
    public function testUpdateServicePriceSuccessfully()
    {
        $this->servicePrice = $this->createServicePrice($this->serviceType->service_category_id, $this->serviceType->id, $this->vendorInfo->id);
        $this->createVendorAvaliableService($this->serviceCategory->id, $this->vendorInfo->id);
        $requestBody = [
            "subServiceCategoryId"  => $this->subServiceCategory->id,
            "serviceTypeId"=>$this->serviceType->id,
            "price"=> config('mock_data.plumbingServicePrice'),
        ];
        $response = $this->json('PUT', 'api/water-and-plumbing/service-price/'. $this->servicePrice->id, $requestBody, $this->headers);
        $response->assertOk();
        $response->assertJson(
            $this->successJson(
                [
                    "id"=>1,
                    "vendorId"=>$this->vendorInfo->id,
                    "serviceCategory"=>[
                        "id"=> config('enums.serviceCategory.plumbing'),
                        "name"=> config('mock_data.plumbingServiceCategory'),
                    ],
                    "serviceType"=>[
                        "id"=> $this->serviceType->id,
                        "name"=> config('mock_data.plumbingServiceCategoryName'),
                    ],
                    "price"=> config('mock_data.plumbingServicePrice'),
                ],
                $this->successStatusCode,
                $this->successMsg
            )
        );
    }

    public function testDeleteServicePriceSuccessfully()
    {
        $this->createVendorAvaliableService($this->serviceCategory->id, $this->vendorInfo->id);
        $this->servicePrice = $this->createServicePrice($this->serviceType->service_category_id, $this->serviceType->id, $this->vendorInfo->id);
        $response = $this->json('DELETE', 'api/water-and-plumbing/service-price/'.$this->servicePrice->id, [], $this->headers);
        $response->assertOk();
        $response->assertJson(
            $this->successJson(
                null,
                $this->successStatusCode,
                $this->successMsg
            )
        );
    }
    
    public function testDeleteNotFound()
    {
        $this->createVendorAvaliableService($this->serviceCategory->id, $this->vendorInfo->id);
        $this->servicePrice = $this->createServicePrice($this->serviceType->service_category_id, $this->serviceType->id, $this->vendorInfo->id);
        $response = $this->json('DELETE', 'api/water-and-plumbing/service-price/10', [], $this->headers);
        $response->assertJson(
            $this->successJson(
                null,
                config('http_status.badRequest'),
                trans('message.notFoundMsg')
            )
        );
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
            'name' => config('mock_data.plumbingServiceType'),
            'price_unit' => config('mock_data.plumbingSubServiceType.priceUnit')
        ]);
    }

    public function createPlumbingServiceType($serviceId, $subServiceCatId)
    {
        return ServiceType::create([
            'service_category_id' => $serviceId,
            'service_name' => config('mock_data.plumbingServiceCategoryName'),
            'sub_service_category_id' => $subServiceCatId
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