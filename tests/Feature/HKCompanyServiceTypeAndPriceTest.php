<?php

namespace Tests\Feature;
use Tests\TestCase;

class HKCompanyServiceTypeAndPriceTest extends TestCase
{

    public function setUp(): void
    {
        parent::setUp();
    }

    public function prepareRequestBody($subSeviceCategoryId)
    {  
        return [
            "serviceName"=>config('mock_data.hkCompanyServiceType.serviceName'),
            "description"=>config('mock_data.hkCompanyServiceType.description'),
            "price"=>config('mock_data.hkCompanyServiceType.price'),
            "subServiceCategoryId" => $subSeviceCategoryId,
            "detailDescription"=>config('mock_data.hkCompanyServiceType.detailDesc')
        ];
    }

    public function testCreateHkCompanyServiceTypeSuccessfully()
    {  

        $this->createVendorAvailableService($this->vendorInfo->id, config('enums.serviceCategory.housekeeping'));

        $response = $this->json('POST', 'api/houseKeepingCompanyServiceType',$this->prepareRequestBody($this->createHKCompanySubServiceCategory->id), $this->headers);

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

        $response = $this->json('PUT', 'api/houseKeepingCompanyServiceType/'.$serviceTypeId, $this->prepareRequestBody($subSeviceCategoryId),$this->headers);
         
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
