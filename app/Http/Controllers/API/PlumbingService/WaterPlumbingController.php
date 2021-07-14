<?php

namespace App\Http\Controllers\API\PlumbingService;

use App\Http\Controllers\Controller;
use App\Http\Requests\PlumbingService\CreateServicePriceRequest;
use App\Http\Resources\waterPlumbingServices\SubServiceCategoryListResource;
use App\Http\Utilities\HttpResponseUtility;
use App\Services\PlumbingService\WaterPlumbingService;
use Illuminate\Http\Request;

class WaterPlumbingController extends Controller
{
    public function __construct(HttpResponseUtility $httpResponseUtility, WaterPlumbingService $waterPlumbingService)
    {
        $this->httpResponseUtility = $httpResponseUtility;
        $this->waterPlumbingService = $waterPlumbingService;
    }

    public function getSubServiceCategory()
    {
        return $this->httpResponseUtility->successResponse(SubServiceCategoryListResource::collection($this->waterPlumbingService->getSubCategoryListByCategoryId(config('enums.serviceCategory.plumbing'))));
    }

    public function createServicePrice(CreateServicePriceRequest $request)
    {
        $this->waterPlumbingService->createPlumbingServicePrice($request);

        return $this->httpResponseUtility->createResponse();
    }

    public function getServicePrice(Request $request)
    {
        return $this->httpResponseUtility->successResponse(PlumbingServicePriceResource::collection($this->waterPlumbingService->getServicePrice($request)));
    }
}
