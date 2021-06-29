<?php

namespace Tests\Feature;
use Tests\TestCase;
use App\Models\Service\ServiceType;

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

        // $this->createVendorAvailableService($this->vendorInfo->id, config('enums.serviceCategory.housekeeping'));
        // $subSeviceCategoryId = $this->createHKCompanySubServiceCategory()->id;

        // $requestBody = [
        //         "serviceName"=>"8hr cleaning",
        //         "description"=>"required",
        //         "price"=>"350",
        //         "subServiceCategoryId"=> $subSeviceCategoryId,
        //         "detailDescription"=>"Cleaning, stocking and supplying designated facility areas (dusting, sweeping, vacuuming, mopping, cleaning ceiling vents, restroom cleaning etc) Performing and documenting routine inspection and maintenance activities. Carry out heavy cleaning tasks and special projects."
        // ];

        // dd(ServiceType::all());

        // $response = $this->json('PUT', 'api/houseKeepingCompanyServiceType/'.$subSeviceCategoryId, $requestBody,$this->headers);
         
        // $response->assertOk();

        // $response->assertJson($this->successJson(
        //     null,
        //     $this->successStatusCode,
        //     trans('message.updateSuccessMsg')
        // ));
    }

    // public function testDeleteCompanyServiceTypeSuccessfully()
    // {  
    //     $requestBody = [
    //         "loginType"=> "email",
    //         "phoneOrEmail"=>config('mock_data.email'),
    //         "password"=>config('mock_data.password'),
    //         "deviceId"=> config('mock_data.deviceId'),
    //         "deviceToken"=> config('mock_data.deviceToken'),
    //         "deviceOsType"=> "ios"
    //     ];

    //     $response = $this->json('POST', 'api/login', $requestBody, []);
        
    //     $response->assertOk();

    //     $response->assertJson($this->successJson(
    //         [
    //             "user"=>[
    //                 "id"=>1,
    //                 "name"=>config('mock_data.name'),
    //                 "profile"=>getFileUrlFromAkoneyaMedia(config('mock_data.fakeProfile')),
    //                 "loginType"=>"email",
    //                 "email"=>config('mock_data.email'),
    //                 "phone"=>config('mock_data.phone'),
    //                 "vendorId"=>1,
    //                 "vendorName"=>config('mock_data.vendorInfo.name'),
    //                 "isIndividual"=>false
    //             ],
    //         ],
    //         $this->successStatusCode,
    //         trans('message.successMsg')
    //     ));
    // }

}
