<?php

namespace App\Http\Controllers\API\PlumbingService;

use App\Http\Controllers\Controller;
use App\Http\Resources\VendorServices\SubServiceCategoryListResource;
use App\Http\Utilities\HttpResponseUtility;
use App\Services\VendorServices\VendorService;

class PlumbingServiceController extends Controller
{
    public function __construct(HttpResponseUtility $httpResponseUtility, VendorService $vendorService)
    {
        $this->httpResponseUtility = $httpResponseUtility;
        $this->vendorService = $vendorService;
    }

    public function getSubServiceCategory()
    {
        return $this->httpResponseUtility->successResponse(SubServiceCategoryListResource::collection($this->vendorService->getSubCategoryListByCategoryId(config('enums.serviceCategory.plumbing'))));
    }
}
