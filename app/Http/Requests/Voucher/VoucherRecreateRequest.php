<?php

namespace App\Http\Requests\Voucher;

use App\Http\Requests\BaseRequest;
use App\Rules\Base64PNGImageRule;

class VoucherRecreateRequest extends BaseRequest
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
            'oldVoucherId' => 'required|integer|min:1',
            'discountPercent' => 'nullable|numeric|min:0|max:100',
            'discountAmount' => 'nullable|numeric|min:0',
            'remark' => 'nullable',
            'sign' => ['nullable',new Base64PNGImageRule],
            'details' => 'required|array|max:30',
            'details.*.serviceTypeId' => 'nullable|min:1',
            'details.*.isFreeText' => 'required|boolean',
            'details.*.description' => 'required_if:details.*.isFreeText,true',
            'details.*.isFoc' => 'required|boolean',
            'details.*.price' => 'required|numeric',
            'details.*.qty' => 'required|integer|min:1',
            'details.*.discountPercent' => 'nullable|numeric|min:0|max:100',
            'details.*.discountAmount' => 'nullable|numeric|min:0',
        ];
    }
}
