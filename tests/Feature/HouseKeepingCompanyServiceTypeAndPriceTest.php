<?php

namespace Tests\Feature;
use Tests\TestCase;
use App\Models\Service\ServiceCategory;


class HouseKeepingCompanyServiceTypeAndPriceTest extends TestCase
{

    public function setUp(): void
    {
        parent::setUp();
    }

    public function testCreateHkCompanyServiceTypeSuccessfully()
    {  

        $this->createVendorAvailableService($this->vendorInfo->id, config('enums.serviceCategory.housekeeping'));

        $requestBody = [
            "serviceName"=>"12hr cleaning",
            "description"=>"required",
            "price"=>"400",
            "subServiceCategoryId" => $this->createHKCompanySubServiceCategory->id,
            "detailDescription"=>"Cleaning, stocking and supplying designated facility areas (dusting, sweeping, vacuuming, mopping, cleaning ceiling vents, restroom cleaning etc) Performing and documenting routine inspection and maintenance activities. Carry out heavy cleaning tasks and special projects."
        ];

        $response = $this->json('POST', 'api/houseKeepingCompanyServiceType', $requestBody, $this->headers);

        $response->assertJson($this->successJson(
            null,
            $this->createStatusCode,
            trans('message.createSuccessMsg')
        ));
    }

    public function testUpdateCompanyServiceTypeSuccessfully()
    {  

        $this->createVendorAvailableService($this->vendorInfo->id, config('enums.serviceCategory.housekeeping'));
        $subSeviceCategoryId = $this->createHKCompanySubServiceCategory()->id;

        $serviceTypeId =$this->createHKCompanyServiceType($subSeviceCategoryId)->id;

        $requestBody = [
                "serviceName"=>"8hr cleaning",
                "description"=>"required",
                "price"=>"350",
                "subServiceCategoryId"=> $subSeviceCategoryId,
                "detailDescription"=>"Cleaning, stocking and supplying designated facility areas (dusting, sweeping, vacuuming, mopping, cleaning ceiling vents, restroom cleaning etc) Performing and documenting routine inspection and maintenance activities. Carry out heavy cleaning tasks and special projects."
        ];

        $response = $this->json('PUT', 'api/houseKeepingCompanyServiceType/'.$serviceTypeId, $requestBody,$this->headers);
         
        $response->assertOk();

        $response->assertJson($this->successJson(
            null,
            $this->successStatusCode,
            trans('message.updateSuccessMsg')
        ));
    }

    public function testDeleteCompanyServiceTypeSuccessfully()
    {  
        $this->createVendorAvailableService($this->vendorInfo->id, config('enums.serviceCategory.housekeeping'));
        
        $subSeviceCategoryId = $this->createHKCompanySubServiceCategory()->id;

        $serviceTypeId =$this->createHKCompanyServiceType($subSeviceCategoryId)->id;

        $response = $this->json('DELETE', 'api/houseKeepingCompanyServiceType/'.$serviceTypeId,[],$this->headers);
         
        $response->assertOk();

        $response->assertJson($this->successJson(
            null,
            $this->successStatusCode,
            trans('message.deleteSuccessMsg')
        ));
    }

}
