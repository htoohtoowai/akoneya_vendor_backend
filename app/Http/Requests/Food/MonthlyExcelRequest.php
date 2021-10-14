<?php

namespace App\Http\Requests\Food;

use Illuminate\Foundation\Http\FormRequest;

class MonthlyExcelRequest extends FormRequest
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
            'reportType' => 'required|in:'.implode(',', ['1', '2']),
        ];
    }
}
