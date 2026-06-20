<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateDonorRequest extends FormRequest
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
            'name' => ['required'],
            'contact_number' => ['required'],
            'email' => ['required'],
            'address' => ['required'],
            'province' => ['required'],
            'district' => ['required'],
        ];
    }

    public function messages()
    {
        return [
            'name.required' => 'Name is required',
            'contact_number.required' => 'Contact Number is required',
            'email.required' => 'Email is required',
            'address.required' => 'Address is required',
            'province.required' => 'Province is required',
            'district.required' => 'District is required',
        ];
    }
}
