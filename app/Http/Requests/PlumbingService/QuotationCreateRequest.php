<?php

namespace App\Http\Requests\PlumbingService;

use App\Http\Requests\BaseRequest;

class QuotationCreateRequest extends BaseRequest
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
            'discount' => 'numeric|required',
            'remark' => 'string|nullable',
            'coverLetter' => 'string|nullable',
            'isRecreate' => 'boolean|required',
            'details' => 'required',
            'details.*.serviceTypeId' => 'numeric|required',
            'details.*.subServiceCatId' => 'numeric|required',
            'details.*.price' => 'numeric|required',
            'details.*.discountAmount' => 'numeric|required',
            'details.*.discountPercent' => 'numeric|required',
            'details.*.isFreeText' => 'boolean|required',
            'details.*.description' => 'string|required_if:details.*.isFreeText,true',
        ];
    }
}
