<?php

namespace App\Http\Requests\Voucher;

use Illuminate\Foundation\Http\FormRequest;

use App\Http\Requests\BaseRequest;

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
            'discountPercent' => 'nullable|integer|min:0|max:100',
            'discountAmount' => 'nullable|integer|min:0',
            'remark' => 'nullable',
            'details' => 'required|array|max:30',
            'details.*.serviceTypeId' => 'nullable|min:1',
            'details.*.isFreeText' => 'required|boolean',
            'details.*.description'=> 'required_if:details.*.isFreeText,true',
            'details.*.isFoc' => 'required|boolean',
            'details.*.price' => 'required|integer|min:0',
            'details.*.qty' => 'required|integer|min:1',
            'details.*.discountPercent' => 'nullable|integer|min:0|max:100',
            'details.*.discountAmount'  => 'nullable|integer|min:0'
        ];
    }
}
