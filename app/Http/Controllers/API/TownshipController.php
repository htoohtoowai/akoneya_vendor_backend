<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\TownshipService;
use App\Http\Utilities\HttpResponseUtility;
use App\Http\Resources\TownshipListResource;

class TownshipController extends Controller
{
    public function __construct(TownshipService $townshipService, HttpResponseUtility $httpResponseUtility)
    {
        $this->townshipService = $townshipService;
        $this->httpResponseUtility = $httpResponseUtility;
    }

    public function getByZoneId($zoneId)
    {
    	$townships = $this->townshipService->getByZoneId($zoneId);

        $data = TownshipListResource::collection($townships);

		return  $this->httpResponseUtility->successResponse($data);
    }
}
