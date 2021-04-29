<?php

namespace App\Http\Controllers\API\VendorService;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\VendorServices\PriceCreateRequest;
use App\Http\Requests\VendorServices\PriceUpdateRequest;
use App\Http\Resources\VendorServices\PriceCreateResource;
use App\Http\Resources\VendorServices\PriceUpdateResource;
use App\Http\Resources\VendorServices\ServicePriceListResourceCollection;
use App\Services\VendorServices\PriceService;
use App\Http\Utilities\HttpResponseUtility;
use App\Filters\VendorServices\PriceFilter;

class PriceController extends Controller
{
    public function __construct(PriceService $priceService, HttpResponseUtility $httpResponseUtility)
    {
        $this->priceService = $priceService;
        $this->httpResponseUtility = $httpResponseUtility;
        $this->nextId = null;
    }

    public function create(PriceCreateRequest $request)
    {
        $servicePrice = $this->priceService->create($request);
        return $this->httpResponseUtility->createResponse(new PriceCreateResource($servicePrice));
    }

    public function update($priceId, PriceUpdateRequest $request)
    {
        $updated = $this->priceService->update($priceId, $request);
        return $this->httpResponseUtility->successResponse(new PriceUpdateResource($updated), null, trans('message.updateSuccessMsg'));
    }

    public function delete($priceId, Request $request)
    {
        $this->priceService->deletePrice($priceId, $request);

        return $this->httpResponseUtility->successResponse(null, null, trans('message.deleteSuccessMsg'));
    }

    public function getAllServicePrice($categoryId, Request $request)
    {
        $data = $this->priceService->getAllServicePrice($request, $categoryId, $request->nextId);
        if (empty($data)) {
            $servicePrice = new ServicePriceListResourceCollection($data, $this->nextId);
        } else {
            $servicePrice = new ServicePriceListResourceCollection($data['result'], $data['nextId']);
        }
        return $this->httpResponseUtility->successResponse($servicePrice);
    }
}
