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
            'coverLetter' => 'string|nullable',
            'isRecreate' => 'boolean|required',
            'details' => 'required',
            'details.*.serviceTypeId' => 'numeric|required',
            'details.*.subServiceCategoryId' => 'numeric|required',
            'details.*.buildingTypeId' => 'numeric|required',
            'details.*.electricalServiceCategoryId' => 'numeric',
            'details.*.quantity' => 'numeric|required',
            'details.*.price' => 'numeric|required',
            'details.*.note' => 'string',
        ];
    }
}
