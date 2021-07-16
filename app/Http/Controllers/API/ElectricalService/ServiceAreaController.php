<?php

namespace App\Http\Controllers\API\ElectricalService;

use App\Http\Controllers\Controller;
use App\Http\Utilities\HttpResponseUtility;
use Illuminate\Http\Request;
use App\Http\Resources\ElectricalService\ServiceAreaListResource;
use App\Services\ElectricalService\ServiceAreaService;
use App\Filters\ElectricalService\DateFilter;
use App\Http\Resources\ElectricalService\OrderListResourceCollection;
use App\Http\Requests\ElectricalService\OrderConfirmRequest;

class ServiceAreaController extends Controller
{
    public function __construct(ServiceAreaService $areaService, HttpResponseUtility $httpResponseUtility)
    {
        $this->areaService = $areaService;
        $this->httpResponseUtility = $httpResponseUtility;
    }

    public function getAllArea(Request $request)
    {
        $areas = $this->areaService->getAllAreaByServiceIdAndAuthId($request->auth_user_id);
        return $this->httpResponseUtility->successResponse(ServiceAreaListResource::collection($areas));
    }

    public function addArea(Request $request)
    {
        $this->areaService->addArea($request);
        return $this->httpResponseUtility->createResponse();
    }

    public function updateArea(Request $request, int $id = 0)
    {
        $this->areaService->updateArea($request, $id);
        return $this->httpResponseUtility->updateResponse();
    }

    public function deleteArea(Request $request, int $id = 0)
    {
        $this->areaService->deleteArea($request, $id);
        return $this->httpResponseUtility->deleteResponse();
    }

}