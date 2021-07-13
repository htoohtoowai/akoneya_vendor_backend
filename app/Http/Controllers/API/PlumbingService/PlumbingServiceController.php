<?php

namespace App\Http\Controllers\API\PlumbingService;

use App\Http\Controllers\Controller;
use App\Http\Requests\PlumbingService\CreateServiceTypeRequest;
use App\Http\Resources\VendorServices\PlumbingServiceTypeResource;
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

    public function createServiceTypeWithServicePrice(CreateServiceTypeRequest $request)
    {
        $this->vendorService->createPlumbingServiceTypeWithServicePrice($request);

        return $this->httpResponseUtility->createResponse();
    }

    public function getServiceTypeWithServicePrice(Request $request)
    {
        return $this->httpResponseUtility->successResponse(PlumbingServiceTypeResource::collection($this->vendorService->getPlumbingServiceTypeWithServicePrice($request)));
    }

    public function orderConfirm(Request $request)
    {
        $this->orderService->confirmOrder($request);
        return $this->httpResponseUtility->createResponse();
    }
}
