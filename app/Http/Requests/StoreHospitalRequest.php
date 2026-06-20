<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreHospitalRequest extends FormRequest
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
            'hospital_name' => ['required'],
            'province' => ['required'],
            'district' => ['required'],

        ];
    }

    public function messages()
    {
        return [
            'hospital_name.required' => 'Hospital Name is required',
            'province.required' => 'Province is required',
            'district.required' => 'District is required',
        ];
    }
}
