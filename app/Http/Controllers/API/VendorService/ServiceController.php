<?php

namespace App\Http\Controllers\API\VendorService;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Resources\VendorServices\ServiceCategoryAvaliableResource;
use App\Http\Resources\VendorServices\HouseKeepingServiceTypeResource;
use App\Http\Resources\VendorServices\ServiceTypeResource;
use App\Http\Resources\VendorServices\SubServiceCategoryListResource;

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
       $serviceAreaAndPrice = $this->vendorService->checkSetup($serviceCategoryId,$request->auth_user_id);
     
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
}
