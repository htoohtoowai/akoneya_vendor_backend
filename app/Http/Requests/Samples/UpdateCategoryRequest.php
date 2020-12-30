<?php

namespace App\Http\Requests\Samples;

use App\Http\Requests\BaseRequest;

class UpdateCategoryRequest extends BaseRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'id' => 'required|max:5',
            'categoryName' => 'required',
        ];
    }

    public function mapper()
    {   
        $validatedData = $this->validated();
        return [
            'category_name' => $validatedData['categoryName']
        ];
    }
}
