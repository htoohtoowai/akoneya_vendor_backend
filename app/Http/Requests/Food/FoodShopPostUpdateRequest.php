<?php

namespace App\Http\Requests\Food;

use App\Http\Requests\BaseRequest;

class FoodShopPostUpdateRequest extends BaseRequest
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
            'title' => 'required|max:50',
            'description' => 'required',
            'price' => 'required|numeric|min:0',
            'mediaList' => 'nullable',
            'mediaList.*' => 'image|file|max:'.config('filesystems.imageSizeLimit'),
            'deletedMediaIds' => 'nullable',
        ];
    }

    public function messages()
    {
        return [
            'mediaList.required' => trans('message.atLeastUploadLimit'),
            'mediaList.max' => trans('message.overMediaUploadLimit'),
            'mediaList.*.image' => trans('message.invalidFileType'),
            'mediaList.*.max' => trans('message.invalidFileSize'),
        ];
    }
}
