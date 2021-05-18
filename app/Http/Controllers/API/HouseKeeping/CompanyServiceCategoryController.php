<?php

namespace App\Http\Controllers\API\HouseKeeping;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Utilities\HttpResponseUtility;
use App\Services\HouseKeeping\CompanyCategoryService;
use App\Http\Resources\HouseKeeping\HkCompanyServiceListResource;

class CompanyServiceCategoryController extends Controller
{
    public function __construct(CompanyCategoryService $companyCategoryService, HttpResponseUtility $httpResponseUtility)
    {
        $this->companyCategoryService = $companyCategoryService;
        $this->successStatusCode = config('http_status.success');
        $this->badRequestStatusCode = config('http_status.badRequest');
        $this->successMsg = config('message.successMsg');
        $this->httpResponseUtility = $httpResponseUtility;

    }

    public function getHkCompanyServicesCategory(Request $request)
    {
        $data = $this->companyCategoryService->getHkCompanyServicesCategory($request);
        return $this->httpResponseUtility->successResponse(HkCompanyServiceListResource::collection($data));
    }

}
