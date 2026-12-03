<?php

namespace App\Laravel\Requests\Api;

use App\Laravel\Requests\ApiRequestManager;

class AdminCreateRequest extends ApiRequestManager
{
    public function rules()
    {
        $rules = [
            'full_name' => "required|string|max:255",
            'email' => "required|email|unique:admins,email",
            'password' => "required|string|max:255|min:8",
        ];

        return $rules;
    }

    public function messages()
    {
        return [
            'full_name.required' => 'Full name is required.',
            'full_name.string'   => 'Full name must be a valid text.',
            'full_name.max'      => 'Full name may not be greater than 255 characters.',

            'email.required' => 'Email address is required.',
            'email.email'    => 'Please provide a valid email address.',
            'email.unique'   => 'This email address is already registered.',

            'password.required' => 'Password is required.',
            'password.string'   => 'Password must be a valid text.',
            'password.max'      => 'Password may not be greater than 255 characters.',
            'password.min'      => 'Password must be at least 8 characters.',
        ];
    }
}
