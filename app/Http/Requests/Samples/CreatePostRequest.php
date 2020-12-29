<?php

namespace App\Http\Requests\Samples;

use App\Http\Requests\BaseRequest;
use App\Rules\Samples\CategoryIdRule;

class CreatePostRequest extends BaseRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'category_id' => [
                'required', 
                new CategoryIdRule()
            ],
            'title' => 'required',
            'description' => 'required',
            'pub_date' => 'required',
        ];
    }
}
