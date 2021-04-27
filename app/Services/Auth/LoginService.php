<?php
namespace App\Services\Auth;

use App\Repositories\Auth\LoginRepository;
use App\Exceptions\NotFoundException;

class LoginService
{
    public function __construct(LoginRepository $loginRepo)
    {
        $this->loginRepo = $loginRepo;
    }

    public function login($request)
    {
        return $this->loginRepo->login($request);
    }

    public function changePassword($request)
    {
        return $this->loginRepo->changePassword($request);
    }

    public function updateOrInsertDeviceToken($request)
    {
        return $this->loginRepo->updateOrInsertDeviceToken($request->auth_user_id,$request->deviceId,$request->deviceToken,$request->deviceOsType);
    }


}