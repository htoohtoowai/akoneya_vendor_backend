<?php

namespace App\Http\Controllers\API\ElectricalService;

use App\Http\Controllers\Controller;
use App\Http\Resources\ElectricalService\SubServiceCategoryResource;
use App\Http\Utilities\HttpResponseUtility;
use App\Services\ElectricalService\ElectricalService;
use Illuminate\Http\Request;

class ElectricalServiceController extends Controller
{
    protected $httpResponseUtility;

    public function __construct(HttpResponseUtility $httpResponseUtility, ElectricalService $electricalService)
    {
        $this->httpResponseUtility = $httpResponseUtility;
        $this->electricalService = $electricalService;
        $this->electricalServiceCategoryId = config('enums.serviceCategory.electrical');
    }

    public function getServiceTypes(Request $request)
    {
        $data = $this->electricalService->getServiceTypeAndPriceWithSubserviceCategory($request->auth_user_id, $this->electricalServiceCategoryId);

        return $this->httpResponseUtility->successResponse(SubServiceCategoryResource::collection($data));
    }
}
