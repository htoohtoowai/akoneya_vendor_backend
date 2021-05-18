<?php
namespace App\Repositories\Auth;
use App\Repositories\BaseRepository;
use JWTAuth;
use App\User;
use App\Models\VendorDeviceToken;

use App\Http\Resources\UserResource;
use App\Exceptions\NotFoundException;
use App\Http\Utilities\HttpResponseUtility;

class LoginRepository extends BaseRepository
{
    public function __construct(HttpResponseUtility $httpResponseUtility)
    {
        $this->httpResponseUtility = $httpResponseUtility;

    }
    public function login($request)
    {
        if($request->loginType == "email"){
            $login = [
                'email' =>$request->phoneOrEmail,
                'password' => $request->password
            ];
        }
        else{
            $login = [
                'phone' =>$request->phoneOrEmail,
                'password' => $request->password
            ];
        }
   
        if (! $token = auth('api')->attempt($login)) {
            return "fail";
        }  

        $vendorUser = $this->getUserInfo($request);

        if($request->deviceId && $request->deviceToken && $request->deviceOsType){
            $this->updateOrInsertDeviceToken($vendorUser->id,$request->deviceId,$request->deviceToken,$request->deviceOsType);
        }
        
        return  ['user'=> $vendorUser, 'accessToken' => toEncryptToken($token)];
      
    }

    public function changePassword($request)
    {   
        User::where('id',$request->auth_user_id)->update(['password'=> bcrypt($request->newPassword)]);
    }

    public function getUserWithAuthId($authId)
    {   
        return User::where('id', $authId)->first();
    }

    public function getUserInfo($data)
    {
        if ($data['loginType'] == "email") {
            $userInfo = User::where('email', $data['phoneOrEmail'])
                                ->first();
        } else {
            $userInfo = User::where('phone', $data['phoneOrEmail'])
                                ->first();
        }

        return  new UserResource($userInfo);

    }

    public function updateOrInsertDeviceToken($vendorUserId,$deviceId,$deviceToken,$deviceOsType)
    {
        if($deviceId != null && $vendorUserId != null) {

            $vendorUserDeviceToken = VendorDeviceToken::where('device_id',$deviceId)->first();

            $data = [
                'vendor_user_id' => $vendorUserId,
                'device_id' => $deviceId,
                'device_token' => $deviceToken,
                'device_os_type' => config("enums.osTypes.$deviceOsType"),
                'last_actived_at' => now()
            ];

            if($vendorUserDeviceToken)
            {
                $vendorUserDeviceToken->update($data);
            }
            else{
                $vendorUserDeviceToken = VendorDeviceToken::create($data);
            }

            return $vendorUserDeviceToken->only('id');
        }
        
    }

}