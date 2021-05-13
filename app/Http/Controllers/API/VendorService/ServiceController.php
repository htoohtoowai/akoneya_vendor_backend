<?php

namespace App\Http\Controllers\API\VendorService;

use App\Http\Controllers\Controller;
use App\Http\Requests\Housekeeping\CreateHKCompanyServiceTypeRequest;
use App\Http\Requests\Housekeeping\UpdateHKCompanyServiceTypeRequest;
use Illuminate\Http\Request;
use App\Http\Resources\VendorServices\ServiceCategoryAvaliableResource;
use App\Http\Resources\VendorServices\HouseKeepingServiceTypeResource;
use App\Http\Resources\VendorServices\ServiceTypeResource;
use App\Http\Resources\VendorServices\SubServiceCategoryListResource;
use App\Http\Resources\HouseKeeping\HkCompanyServiceTypeListResource;
use App\Services\VendorServices\VendorService;
use App\Http\Utilities\HttpResponseUtility;

class ServiceController extends Controller
{
    public function __construct(VendorService $vendorService,HttpResponseUtility $httpResponseUtility)
    {
        $this->vendorService = $vendorService;
        $this->httpResponseUtility = $httpResponseUtility;
    }

    public function getServiceCategoryList(Request $request)
    {
        $vendorServices = $this->vendorService->getAllServiceCategoryList($request);
        $data = ServiceCategoryAvaliableResource::collection($vendorServices);
        return $this->httpResponseUtility->successResponse($data);
    }

    public function getSubCategoryListByCategoryId($id)
    {
        $getSubServices = $this->vendorService->getSubCategoryListByCategoryId($id);

        $data = SubServiceCategoryListResource::collection($getSubServices);

        return $this->httpResponseUtility->successResponse($data);
    }

    public function getServiceTypeList($id,Request $request)
    {
        $vendorServiceType = $this->vendorService->getServiceTypeList($id,$request);
        $data = ServiceTypeResource::collection($vendorServiceType);
        return $this->httpResponseUtility->successResponse($data);
    }

    public function checkSetup($serviceCategoryId,Request $request)
    {

        $vendorId = $this->getUserInfo($request->auth_user_id)->vendor_id;

       $serviceAreaAndPrice = $this->vendorService->checkSetup($serviceCategoryId,$vendorId);
     
       if($serviceAreaAndPrice['serviceArea'] && $serviceAreaAndPrice['servicePrice'] ){
            return $this->httpResponseUtility->successResponse(["hasSetup" => true]);

       }
       return $this->httpResponseUtility->successResponse(["hasSetup" => false]);

    }

    public function getHKServiceTypeList($id,Request $request)
    {
        $vendorServiceType = $this->vendorService->getHKServiceTypeList($id,$request);
        $data = HouseKeepingServiceTypeResource::collection($vendorServiceType);
        return $this->httpResponseUtility->successResponse($data);
    }

    public function getHKCompanyServiceTypeList(Request $request)
    {
        $getSubServices = $this->vendorService->getHKCompanyServiceTypeList($request);

        return $this->httpResponseUtility->successResponse(HkCompanyServiceTypeListResource::collection($getSubServices));
    }

    public function createHKCompanyServiceType(CreateHKCompanyServiceTypeRequest $request)
    {
        $this->vendorService->createHKCompanyServiceType($request);
        return $this->httpResponseUtility->createResponse();
    }

    public function updateHKCompanyServiceType($serviceTypeId,UpdateHKCompanyServiceTypeRequest $request)
    {
        $this->vendorService->updateHKCompanyServiceType($serviceTypeId,$request);
        return $this->httpResponseUtility->updateResponse();
    }

    public function deleteHKCompanyServiceType($id,Request $request)
    {
        $this->vendorService->deleteHKCompanyServiceType($id,$request);

        return $this->httpResponseUtility->deleteResponse();
    }

}
