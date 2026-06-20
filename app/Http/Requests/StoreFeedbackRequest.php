<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreFeedbackRequest extends FormRequest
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
            'system_service' => ['required'],
            'attentiveness' => ['required'],
            'service_during_donation' => ['required'],
            'service_after_donation' => ['required'],
        ];
    }

    public function messages()
    {
        return [
            'system_service.required' => 'System Service is required',
            'attentiveness.required' => 'Attentiveness is required',
            'service_during_donation.required' => 'Service During the Blood Donation is required',
            'service_after_donation.required' => 'Service After Donation is required',
        ];
    }
}
