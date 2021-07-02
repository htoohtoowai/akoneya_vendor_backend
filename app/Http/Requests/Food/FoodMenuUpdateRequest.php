<?php

namespace App\Http\Requests\Food;

use App\Http\Requests\BaseRequest;

class FoodMenuUpdateRequest extends BaseRequest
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
            'foodShopId' => 'required',
            'description' => 'required',
            'image' => 'required',
            'price' => 'required',
            'foodShopCategoryId' => 'required',
            'mealType' => 'required',
            'option' => 'required',
        ];
    }
}
