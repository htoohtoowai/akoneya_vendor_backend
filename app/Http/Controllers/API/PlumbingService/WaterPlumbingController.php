<?php

namespace App\Http\Controllers\API\PlumbingService;

use App\Http\Controllers\Controller;
use App\Http\Requests\PlumbingService\CreateServicePriceRequest;
use App\Http\Resources\PlumbingService\PriceUpdateResource;
use App\Http\Resources\PlumbingService\ServicePriceListResourceCollection;
use App\Http\Resources\PlumbingService\SubServiceCategoryListResource;
use App\Http\Utilities\HttpResponseUtility;
use App\Services\PlumbingService\WaterPlumbingService;
use App\Services\VendorServices\VendorService;
use Illuminate\Http\Request;

class WaterPlumbingController extends Controller
{
    public function __construct(HttpResponseUtility $httpResponseUtility, WaterPlumbingService $waterPlumbingService, VendorService $vendorService)
    {
        $this->httpResponseUtility = $httpResponseUtility;
        $this->waterPlumbingService = $waterPlumbingService;
        $this->vendorService = $vendorService;
    }

    public function getSubServiceCategoryWithServiceTypeAndPrice(Request $request)
    {
        // dd($this->vendorService->getSubServiceCategoryWithServiceTypeAndPrice(config('enums.serviceCategory.plumbing'), $request->auth_user_id));

        return $this->httpResponseUtility->successResponse(SubServiceCategoryListResource::collection($this->vendorService->getSubServiceCategoryWithServiceTypeAndPrice(config('enums.serviceCategory.plumbing'), $request->auth_user_id)));
    }

    public function createServicePrice(CreateServicePriceRequest $request)
    {
        $this->waterPlumbingService->createPlumbingServicePrice($request);

        return $this->httpResponseUtility->createResponse();
    }

    public function getServicePrice(Request $request)
    {
        $data = $this->waterPlumbingService->getAllServicePrice($request, $request->nextId);
        if (empty($data)) {
            $servicePrice = new ServicePriceListResourceCollection($data, $this->nextId);
        } else {
            $servicePrice = new ServicePriceListResourceCollection($data['result'], $data['nextId']);
        }

        return $this->httpResponseUtility->successResponse($servicePrice);
    }

    public function updateServicePrice(CreateServicePriceRequest $request, $id)
    {
        $servicePrice = $this->waterPlumbingService->updateServicePrice($request, $id);

        return $this->httpResponseUtility->successResponse(new PriceUpdateResource($servicePrice), null, trans('message.updateSuccessMsg'));
    }

    public function deleteServicePrice(Request $request, $id)
    {
        $this->waterPlumbingService->deleteServicePrice($request, $id);

        return $this->httpResponseUtility->successResponse(null, null, trans('message.deleteSuccessMsg'));
    }
}
