<?php

namespace App\Http\Requests\Food;

use App\Http\Requests\BaseRequest;

class MonthlyReportRequest extends BaseRequest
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
            'date' => 'nullable|date_format:"Y-m"',
            'showBy' => 'required|in:'.implode(',', ['1', '2']),
            'orderListType' => 'required|in:'.implode(',', ['0', '1', '2']),
        ];
    }
}
