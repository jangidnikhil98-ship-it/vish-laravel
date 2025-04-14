<?php

namespace App\Http\Requests\Frontend;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Class StoreRegistrationRequest.
 */

class StoreRegistrationRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */

    public function rules()
    {
        return [
            'firstName' => ['required', 'string'],
            'lastName' => ['required', 'string'],
            'jobTitle' => ['required', 'string'],
            'companyName' => ['required', 'string'],
            'phone' => ['required'],
            'countryId' => ['required'],
            'city' => ['required', 'string'],
            'password' => ['required', 'string'],
            'countryId' => ['required', 'string'],
            'email' => ['required']

        ];
    }

    /**
     * Get the error messages for the defined validation rules.
     *
     * @return array
     */
    public function messages()
    {
        return [
            'first_name.required' => 'First Name is required',
            'last_name.required' => 'Last Name is required',
            'g-recaptcha-response.required' => 'Google captcha is required'
        ];
    }
}