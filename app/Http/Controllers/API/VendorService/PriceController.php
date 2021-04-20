<?php

namespace App\Http\Controllers\API\VendorService;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\VendorServices\PriceCreateRequest;
use App\Http\Requests\VendorServices\PriceUpdateRequest;
use App\Http\Resources\VendorServices\PriceCreateResource;
use App\Services\VendorServices\PriceService;
use App\Http\Utilities\HttpResponseUtility;

class PriceController extends Controller
{
    public function __construct(PriceService $priceService,HttpResponseUtility $httpResponseUtility)
    {
        $this->priceService = $priceService;
        $this->httpResponseUtility = $httpResponseUtility;
    }

    public function create(PriceCreateRequest $request)
    {
        $vendorId = 2;
        $servicePrice = $this->priceService->create($request, $vendorId);
        return $this->httpResponseUtility->createResponse(new PriceCreateResource($servicePrice));
    }

    public function update($priceId, PriceUpdateRequest $request)
    {
        $updated = $this->priceService->update($priceId, $request);
        return $this->httpResponseUtility->successResponse(new PriceUpdateResource($updated),null,trans('message.updateSuccessMsg'));
    }

    public function delete($priceId,Request $request)
    {
        $this->priceService->deletePrice($postId, $request);

        return $this->httpResponseUtility->successResponse(null,null,trans('message.deleteSuccessMsg'));
    }

}
