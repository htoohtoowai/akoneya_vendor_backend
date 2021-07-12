<?php 

namespace App\Http\Controllers\API\ElectricalService;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Utilities\HttpResponseUtility;
use App\Services\ElectricalService\ElectricalService;
use App\Http\Resources\ElectricalService\SubServiceCategoryListResource;
use App\Http\Resources\VendorServices\ServiceTypeResource;

class ElectricalServiceController extends Controller
{
    protected $httpResponseUtility;

    public function __construct(HttpResponseUtility $httpResponseUtility, ElectricalService $electricalService)
    {
        $this->httpResponseUtility = $httpResponseUtility;
        $this->electricalService = $electricalService;
        $this->electricalServiceCategoryId = config('enums.serviceCategory.electrical');
    }

    public function getSubserviceCategory(Request $request)
    {
        $data = $this->electricalService->getSubserviceCategory($request->auth_user_id, $this->electricalServiceCategoryId);
        return $this->httpResponseUtility->successResponse(SubServiceCategoryListResource::collection($data));
    }

    public function getServiceType(Request $request, $id)
    {
        $data = $this->electricalService->getServiceType($request->auth_user_id, $id, $this->electricalServiceCategoryId);
        return $this->httpResponseUtility->successResponse(ServiceTypeResource::collection($data));
    }
}