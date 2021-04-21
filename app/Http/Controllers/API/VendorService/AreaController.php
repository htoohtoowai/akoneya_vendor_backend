<?php

namespace App\Http\Controllers\API\VendorService;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\VendorServices\AreaService;
use App\Http\Utilities\HttpResponseUtility;
use App\Http\Requests\VendorServices\AreaCreateRequest;
use App\Http\Requests\VendorServices\AreaUpdateRequest;
use App\Http\Resources\Service\AreaCreateResource;
use App\Http\Resources\Service\AreaListResource;

use Tymon\JWTAuth\JWTAuth;

class AreaController extends Controller
{

    public function __construct(AreaService $areaService,HttpResponseUtility $httpResponseUtility)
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
        $area = $this->areaService->addArea($request);

        return $this->httpResponseUtility->createResponse(new AreaCreateResource($area));
    }

    public function updateArea(AreaUpdateRequest $request, $id)
    {
        $updatedArea = $this->areaService->updateArea($request, $id);

        return $this->httpResponseUtility->updateResponse(new AreaCreateResource($updatedArea));
    }

    public function deleteArea($id)
    {
        $this->areaService->deleteArea($id); 

        return $this->httpResponseUtility->deleteResponse();
    }
}
