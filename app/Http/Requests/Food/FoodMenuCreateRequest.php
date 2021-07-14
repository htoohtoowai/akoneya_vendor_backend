<?php

namespace App\Http\Requests\Food;

use App\Http\Requests\BaseRequest;

class FoodMenuCreateRequest extends BaseRequest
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
            'name' => 'required',
            'price' => 'required|numeric|min:0',
            'description' => 'required',
            'image' => 'required',
            'foodCategoryId' => 'required',
            'mealType' => 'required',
            'options' => 'nullable|array',
            'options.*.name' => 'required',
            'options.*.price' => 'required|numeric|min:0',
            'addons' => 'nullable|array',
            'addons.*.name' => 'required',
            'addons.*.price' => 'required|numeric|min:0',
        ];
    }
}
