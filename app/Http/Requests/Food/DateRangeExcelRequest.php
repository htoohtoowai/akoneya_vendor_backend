<?php

namespace App\Http\Requests\Food;

use Illuminate\Foundation\Http\FormRequest;

class DateRangeExcelRequest extends FormRequest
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
            'startDate' => 'nullable|date_format:"Y-m-d"',
            'endDate' => 'nullable|date_format:"Y-m-d"',
            'reportType' => 'required|in:'.implode(',', ['1', '2']),
        ];
    }
}
