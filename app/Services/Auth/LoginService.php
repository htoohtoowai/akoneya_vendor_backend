<?php
namespace App\Services\Auth;

use App\Repositories\Auth\LoginRepository;
use App\Exceptions\NotFoundException;
use App\Exceptions\BadRequestException;
use Illuminate\Support\Facades\Hash;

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
        $user = $this->loginRepo->getUserWithAuthId($request->auth_user_id);

        if (!Hash::check($request->currentPassword, $user->password)) {

            throw new BadRequestException(trans('message.currentPasswordFail'));
        } 
      
        if($request->newPassword != $request->confirmNewPassword){
            throw new BadRequestException(trans('message.passwordNotMatch'));
        }

        return $this->loginRepo->changePassword($request);
    }
    public function profile($request)
    {
        return $this->loginRepo->getUserWithAuthId($request->auth_user_id);
    }
    
    public function updateOrInsertDeviceToken($request)
    {
        return $this->loginRepo->updateOrInsertDeviceToken($request->auth_user_id,$request->deviceId,$request->deviceToken,$request->deviceOsType);
    }


}