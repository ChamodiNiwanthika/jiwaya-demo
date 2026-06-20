<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreBloodCampRequest extends FormRequest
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
            'camp_name' => ['required'],
            'date' => ['required', 'after:tomorrow'],
            'address' => ['required'],
            'start_time' => ['required'],
            'end_time' => ['required'],
            'province' => ['required'],
            'district' => ['required'],
        ];
    }

    public function messages()
    {
        return [
            'camp_name.required' => 'Camp Name is required',
            'date.required' => 'Date is required',
            'date.after' => 'Date should be future day',
            'address.required' => 'Address is required',
            'start_time.required' => 'Start Time is required',
            'end_time.required' => 'End Time is required',
            'province.required' => 'Province is required',
            'district.required' => 'District is required',
        ];
    }
}
