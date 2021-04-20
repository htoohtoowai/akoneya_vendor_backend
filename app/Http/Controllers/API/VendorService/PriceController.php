<?php

namespace App\Http\Controllers\API\VendorService;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\VendorServices\PriceCreateRequest;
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
        $price = $this->priceService->create($request);
        return $this->httpResponseUtility->createResponse(new PriceCreateResource($price));
    }

}
