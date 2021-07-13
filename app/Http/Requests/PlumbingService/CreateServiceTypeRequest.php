<?php

namespace App\Http\Requests\PlumbingService;

use App\Http\Requests\BaseRequest;

class CreateServiceTypeRequest extends BaseRequest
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
            'serviceName' => 'required',
            'mmServiceName' => 'nullable',
            'description' => 'nullable',
            'price' => 'required',
            'subServiceCategoryId' => 'required',
            'detailDescription' => 'nullable',
        ];
    }
}
