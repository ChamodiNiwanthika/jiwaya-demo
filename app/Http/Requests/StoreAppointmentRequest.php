<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreAppointmentRequest extends FormRequest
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
            'bank_name' => ['required'],
            'date' => ['required', 'after:tomorrow'],
            'time' => ['required'],
        ];
    }

    public function messages()
    {
        return [
            'bank_name.required' => 'Blood Bank is required',
            'date.required' => 'Date is required',
            'date.after' => 'Date should be future day',
            'time.required' => 'Time is required',
        ];
    }
}
