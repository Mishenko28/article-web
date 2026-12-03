<?php

namespace App\Laravel\Requests\Api;

use App\Laravel\Requests\ApiRequestManager;

class AdminUpdateRequest extends ApiRequestManager
{
    public function rules()
    {
        $rules = [
            'full_name' => "nullable|string|max:255",
            'email' => "nullable|email|unique:admins,email," . $this->id,
            'password' => "nullable|string|max:255|min:8",
        ];

        return $rules;
    }

    public function messages()
    {
        return [
            'full_name.string'   => 'Full name must be a valid text.',
            'full_name.max'      => 'Full name may not be greater than 255 characters.',

            'email.email'    => 'Please provide a valid email address.',
            'email.unique'   => 'This email address is already registered.',

            'password.string'   => 'Password must be a valid text.',
            'password.max'      => 'Password may not be greater than 255 characters.',
            'password.min'      => 'Password must be at least 8 characters.',
        ];
    }
}
