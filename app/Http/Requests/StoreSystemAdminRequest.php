<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreSystemAdminRequest extends FormRequest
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
     * @return array<string, mixed>
     */
    public function rules()
    {
        return [
            //
            'name' => ['required'],
            'contact_number' => ['required', 'min:10'],
            'email' => ['required', 'unique:users'],
            'user_role' => ['required', 'integer'],
        ];
    }

    public function messages()
    {
        return [
            'name.required' => 'Name is required',
            'contact_number.required' => 'Contact Number is required',
            'email.required' => 'Email Address is required',
            'user_role.required' => 'User Role is required',
        ];
    }
}
