<?php

namespace App\Http\Requests\Housekeeping;

use App\Http\Requests\BaseRequest;

class CreateHKCompanyServiceTypeRequest extends BaseRequest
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
            'description' => 'required',
            'price' => 'required',
            'subServiceCategoryId' => 'required',
            'detailDescription' => 'required',
        ];
    }
}
