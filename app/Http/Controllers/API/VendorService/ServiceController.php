<?php

namespace App\Http\Controllers\API\VendorService;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Resources\VendorServices\ServiceCategoryResource;
use App\Http\Resources\VendorServices\ServiceTypeResource;
use App\Services\VendorServices\VendorService;
use App\Http\Utilities\HttpResponseUtility;

class ServiceController extends Controller
{
    public function __construct(VendorService $vendorService,HttpResponseUtility $httpResponseUtility)
    {
        $this->vendorService = $vendorService;
        $this->httpResponseUtility = $httpResponseUtility;
    }

    public function getServiceCategoryList()
    {
        $vendorServices = $this->vendorService->getAllServiceCategoryList();
        $data = ServiceCategoryResource::collection($vendorServices);
        return $this->httpResponseUtility->successResponse($data);
    }

    public function getServiceTypeList($id)
    {
        $vendorServiceType = $this->vendorService->getServiceTypeList($id);
        $data = ServiceTypeResource::collection($vendorServiceType);
        return $this->httpResponseUtility->successResponse($data);
    }
}
