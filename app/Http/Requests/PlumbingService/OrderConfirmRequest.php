<?php

namespace App\Http\Requests\PlumbingService;

use Illuminate\Foundation\Http\FormRequest;

class OrderConfirmRequest extends FormRequest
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
            'orderId' => 'required',
            'manPower' => 'required',
            'arrivalTime' => 'required',
            'estDuration' => 'required'
        ];
    }

    public function messages()
    {
        return [
            'arrivalTime.required' => config('message.arrivalTimeRequired'),
            'estDuration.required' => config('message.estDurationRequired'),
        ];
    }
}
