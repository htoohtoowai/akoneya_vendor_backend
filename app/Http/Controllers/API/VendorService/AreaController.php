<?php

namespace App\Http\Controllers\API\VendorService;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\VendorServices\AreaService;
use App\Http\Utilities\HttpResponseUtility;
use App\Http\Requests\VendorServices\AreaCreateRequest;
use App\Http\Requests\VendorServices\AreaUpdateRequest;
use App\Http\Resources\Service\AreaListResource;

class AreaController extends Controller
{

    public function __construct(AreaService $areaService, HttpResponseUtility $httpResponseUtility)
    {
        $this->areaService = $areaService;
        $this->httpResponseUtility = $httpResponseUtility;
    }

    public function areaListByServiceId(Request $request, $serviceId)
    {
        $areas = $this->areaService->getArealistByServiceIdAndAuthId($request->auth_user_id, $serviceId);
        return $this->httpResponseUtility->successResponse(AreaListResource::collection($areas));
    }

    public function addArea(AreaCreateRequest $request)
    {
        $this->areaService->addArea($request);
        return $this->httpResponseUtility->createResponse();
    }

    public function updateArea(AreaUpdateRequest $request,$serviceId,$id)
    {
        $this->areaService->updateArea($request,$serviceId,$id);
        return $this->httpResponseUtility->updateResponse();
    }

    public function deleteArea(Request $request,$serviceId,$id)
    {
        $this->areaService->deleteArea($request,$serviceId,$id); 
        return $this->httpResponseUtility->deleteResponse();
    }
}
