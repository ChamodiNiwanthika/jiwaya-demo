<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreBloodStockRequest extends FormRequest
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
            'donor_nic' => ['required'],
            'date' => ['required', 'after:yesterday'],
            'time' => ['required'],
            'blood_group' => ['required'],
            'blood_bank' => ['required'],
        ];
    }

    public function messages()
    {
        return [
            'donor_id.required' => 'Donor NIC is required',
            'date.required' => 'Date is required',
            'date.after' => 'Date should be today',
            'time.required' => 'Time is required',
            'blood_group.required' => 'Blood Group is required',
            'blood_bank.required' => 'Blood Bank is required',
        ];
    }
}
