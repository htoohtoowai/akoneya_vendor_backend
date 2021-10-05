<?php

namespace App\Http\Requests\Food;

use App\Http\Requests\BaseRequest;

class TopSellingDishRequest extends BaseRequest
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
            'filterStatus' => 'required|in:'.implode(',', ['1', '2','3','4']),
            'sortBy' => 'required|in:'.implode(',', ['1', '2'])
        ];
    }
}
