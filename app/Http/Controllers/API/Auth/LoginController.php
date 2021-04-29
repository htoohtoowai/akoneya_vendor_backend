<?php

namespace App\Http\Controllers\API\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\VendorServices\LoginRequest;
use App\Http\Requests\VendorServices\UpdateOrInsertDeviceTokenRequest;
use App\Http\Requests\VendorServices\ChangePasswordRequest;

use App\Services\Auth\LoginService;
use App\Repositories\ResponseRepository;
use App\Http\Utilities\HttpResponseUtility;
use App\Http\Resources\VendorProfileResource;

class LoginController extends Controller
{
    public function __construct(ResponseRepository $responseRepo, LoginService $loginService, HttpResponseUtility $httpResponseUtility)
    {
        $this->responseRepo = $responseRepo;
        $this->successStatusCode = config('http_status.success');
        $this->badRequestStatusCode = config('http_status.badRequest');
        $this->successMsg = config('message.successMsg');
        $this->loginService = $loginService;
        $this->httpResponseUtility = $httpResponseUtility;

    }
    
    public function login(LoginRequest $request)
    {
        $data = $this->loginService->login($request);

        if($data == "fail"){
            return $this->httpResponseUtility->successResponse(null,trans('message.incorrectAccess'));
        }

        return $this->httpResponseUtility->successResponse($data);

    }

    public function changePassword(ChangePasswordRequest $request)
    {
        $this->loginService->changePassword($request);

        return $this->httpResponseUtility->successResponse(null,trans('message.successChangePassword'));

    }

    public function getProfile(Request $request)
    {
        $profile = $this->loginService->profile($request);

        return $this->httpResponseUtility->successResponse(new VendorProfileResource($profile),trans('message.successMsg'));

    }

    public function updateOrInsertDeviceToken(UpdateOrInsertDeviceTokenRequest $request)
    {
        $this->loginService->updateOrInsertDeviceToken($request);

        return $this->httpResponseUtility->successResponse();

    }
}
