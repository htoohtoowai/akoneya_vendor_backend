<?php

namespace App\Http\Controllers\API\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\Auth\LoginService;
use App\Repositories\ResponseRepository;
use App\Http\Utilities\HttpResponseUtility;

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
    
    public function login(Request $request)
    {
        
        $data = $this->loginService->login($request);

        if($data == "fail"){
            return $this->httpResponseUtility->successResponse(null,trans('message.incorrectAccess'));
        }

        return $this->httpResponseUtility->successResponse($data);



    }
}
