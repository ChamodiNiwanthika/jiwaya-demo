<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreBloodBankRequest extends FormRequest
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
            'contact_number' => ['required', 'min:10' ],
            'email' => ['required', 'unique:users'],
            'address' => ['required'],
            'hospital_name' => ['required'],
        ];
    }

    public function messages()
    {
        return [
            'bank_name.required' => 'Bank Name is required',
            'contact_number.required' => 'Contact Number is required',
            'email.required' => 'Email is required',
            'address.required' => 'Address is required',
            'hospital_name.required' => 'Hospital Name is required',
        ];
    }
}
