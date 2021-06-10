<?php

namespace App\Http\Requests\AirCon;

use Illuminate\Foundation\Http\FormRequest;
use App\Http\Requests\BaseRequest;

class DoneOrderRequest extends BaseRequest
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
            'discountPercent' => 'nullable',
            'discountAmount' => 'nullable',
            'remark' => 'nullable',
            'details.*.serviceTypeId' => 'nullable',
            'details.*.isFreeText' => 'required|boolean',
            'details.*.description'=> 'required_if:details.*.isFreeText,true',
            'details.*.isFoc' => 'required|boolean',
            'details.*.price' => 'required',
            'details.*.qty' => 'required',
            'details.*.discountPercent' => 'nullable',
            'details.*.discountAmount'  => 'nullable'
        ];
    }
}
