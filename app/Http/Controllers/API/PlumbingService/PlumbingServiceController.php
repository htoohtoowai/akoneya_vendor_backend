<?php

namespace App\Http\Controllers\API\PlumbingService;

use App\Http\Controllers\Controller;
use App\Http\Requests\PlumbingService\CreateServicePriceRequest;
use App\Http\Resources\VendorServices\SubServiceCategoryListResource;
use App\Http\Utilities\HttpResponseUtility;
use App\Services\PlumbingService\OrderService;
use App\Services\VendorServices\VendorService;
use Illuminate\Http\Request;

class PlumbingServiceController extends Controller
{
    public function __construct(HttpResponseUtility $httpResponseUtility, VendorService $vendorService, OrderService $orderService)
    {
        $this->httpResponseUtility = $httpResponseUtility;
        $this->vendorService = $vendorService;
        $this->orderService = $orderService;
    }

    public function getSubServiceCategory()
    {
        return $this->httpResponseUtility->successResponse(SubServiceCategoryListResource::collection($this->vendorService->getSubCategoryListByCategoryId(config('enums.serviceCategory.plumbing'))));
    }

    public function createServicePrice(CreateServicePriceRequest $request)
    {
        $this->vendorService->createPlumbingServicePrice($request);

        return $this->httpResponseUtility->createResponse();
    }

    public function getServicePrice(Request $request)
    {
        return $this->httpResponseUtility->successResponse(PlumbingServicePriceResource::collection($this->vendorService->getServicePrice($request)));
    }
}
