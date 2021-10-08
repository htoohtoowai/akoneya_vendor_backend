<?php

namespace App\Http\Controllers\API\ElectricalService;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\ElectricalService\PriceCreateRequest;
use App\Http\Requests\ElectricalService\PriceUpdateRequest;
use App\Http\Resources\ElectricalService\PriceCreateResource;
use App\Http\Resources\ElectricalService\PriceUpdateResource;
use App\Http\Resources\ElectricalService\ServicePriceListResourceCollection;
use App\Services\ElectricalService\PriceService;
use App\Http\Utilities\HttpResponseUtility;

class ElectricalServicePriceController extends Controller
{
    public function __construct(PriceService $priceService, HttpResponseUtility $httpResponseUtility)
    {
        $this->priceService = $priceService;
        $this->httpResponseUtility = $httpResponseUtility;
        $this->nextId = null;
    }

    public function create(PriceCreateRequest $request)
    {
        $servicePrice = $this->priceService->create($request, $request->subServiceCategoryId , $request->serviceTypeId);
        return $this->httpResponseUtility->createResponse(new PriceCreateResource($servicePrice));
    }

    public function update(PriceUpdateRequest $request,$priceId)
    {
        $updated = $this->priceService->update($priceId, $request , $request->subServiceCategoryId , $request->serviceTypeId);
        return $this->httpResponseUtility->successResponse(new PriceUpdateResource($updated), null, trans('message.updateSuccessMsg'));
    }

    public function delete(Request $request,$priceId)
    {
        $this->priceService->deletePrice($request,$priceId);

        return $this->httpResponseUtility->successResponse(null, null, trans('message.deleteSuccessMsg'));
    }

    public function getAllServicePrice(Request $request)
    {
        $data = $this->priceService->getAllServicePrice($request, $request->nextId);
        if (empty($data)) {
            $servicePrice = new ServicePriceListResourceCollection($data, $this->nextId);
        } else {
            $servicePrice = new ServicePriceListResourceCollection($data['result'], $data['nextId']);
        }
        return $this->httpResponseUtility->successResponse($servicePrice);
    }
}
