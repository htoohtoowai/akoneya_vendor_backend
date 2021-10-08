<?php

namespace App\Http\Requests\ElectricalService;

use App\Http\Requests\BaseRequest;

class OrderConfirmRequest extends BaseRequest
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
            'orderId' => 'required',
            'serviceCategoryId' => 'required',
            'arrivalTime' => 'required'
        ];
    }
}
