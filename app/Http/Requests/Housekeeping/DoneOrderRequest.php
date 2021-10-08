<?php

namespace App\Http\Requests\Housekeeping;

use App\Http\Requests\BaseRequest;
use App\Rules\Base64PNGImageRule;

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
            'orderId' => 'required|integer|min:1',
            'discountPercent' => 'nullable|numeric|min:0|max:100',
            'discountAmount' => 'nullable|numeric|min:0',
            'remark' => 'nullable',
            'sign' => ['nullable',new Base64PNGImageRule],
            'details.*.serviceTypeId' => 'numeric|required',
            'details.*.squareFeet' => 'numeric|required',
            'details.*.duration' => 'numeric|required',
            'details.*.description' => 'string|required',
            'details.*.price' => 'numeric|required',
            'details.*.isFreeText' => 'boolean|required',
            'details.*.description' => 'string|required_if:details.*.isFreeText,true',
        ];
    }
}
