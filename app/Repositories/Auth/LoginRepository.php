<?php
namespace App\Repositories\Auth;
use App\Repositories\BaseRepository;
use JWTAuth;
use App\User;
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
        return  ['user'=> $this->getUserInfo($request), 'accessToken' =>  $accessToken = toEncryptToken($token)];
      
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

}