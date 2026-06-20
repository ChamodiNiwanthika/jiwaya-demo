<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreBloodRequestRequest extends FormRequest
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
            //
            'blood_type' => ['required'],
            'request_date' => ['required', 'after:tomorrow'],
            'quantity' => ['required'],
        ];
    }

    public function messages()
    {
        return [
            'blood_type.required' => 'Blood Type is required',
            'request_date.required' => 'Request date is required',
            'request_date.after' => 'Date should be future day',
            'quantity.required' => 'Quantity is required',
        ];
    }
}
