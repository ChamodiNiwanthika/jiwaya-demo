<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreElectronicHealthRecordRequest extends FormRequest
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
            'date' => ['required', 'after:yesterday'],
            'blood_pressure' => ['required'],
            'weight' => ['required'],
            'blood_density_status' => ['required'],
            'patient_examination_note' => ['required'],
        ];
    }

    public function messages()
    {
        return [
            'date.required' => 'Date is required',
            'date.after' => 'Date should be today',
            'blood_pressure.required' => 'Blood Pressure is required',
            'weight.required' => 'Weight is required',
            'blood_density_status.required' => 'Blood Density Status is required',
            'patient_examination_note.required' => 'Patient Examination Note is required',
        ];
    }
}
