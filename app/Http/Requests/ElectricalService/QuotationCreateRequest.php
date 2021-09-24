<?php

namespace App\Http\Requests\ElectricalService;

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
            'cover_letter' => 'string|nullable',
            'is_recreate' => 'boolean|required',
            'details' => 'required',
            'details.*.service_type_id' => 'numeric|required',
            'details.*.is_free_text' => 'boolean|required',
            'details.*.quantity' => 'numeric|required',
            'details.*.price' => 'numeric|required',
            'details.*.discount_amount' => 'numeric|required',
            'details.*.discount_percent' => 'numeric|required',
            'details.*.description' => 'string|required_if:details.*.is_free_text,true',
        ];
    }
}
