<?php

namespace App\Http\Requests\VendorServices;

use App\Http\Requests\BaseRequest;

class LoginRequest extends BaseRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'loginType' => 'required',
            'phoneOrEmail' => 'required',
            'password' => 'required',
            'deviceId' => 'required',
            'deviceToken' => 'required',
            'deviceOsType' => 'required',

        ];
    }
}
