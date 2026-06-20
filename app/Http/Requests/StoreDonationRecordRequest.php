<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreDonationRecordRequest extends FormRequest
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
            'time' => ['required'],
            'bank_name' => ['required'],
        ];
    }

    public function messages()
    {
        return [
            'time.required' => 'Time is required',
            'bank_name.required' => 'Bank Name is required',
        ];
    }
}
