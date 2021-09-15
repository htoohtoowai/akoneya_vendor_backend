<?php

namespace App\Http\Requests\Food;

use App\Http\Requests\BaseRequest;

class FoodShopTimeStatusRequest extends BaseRequest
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
            'status' => 'required',
            'closeStartDate' => 'required_if:status,3|date_format:Y-m-d|after:yesterday',
            'closeEndDate' => 'required_if:status,3|date_format:Y-m-d|after:closeStartDate'
        ];
    }
}
