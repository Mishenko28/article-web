<?php

namespace App\Laravel\Requests\Api;

use App\Laravel\Requests\ApiRequestManager;

class UserUpdateRequest extends ApiRequestManager
{
    public function rules()
    {
        $rules = [
            'first_name' => 'nullable|string|max:255',
            'middle_name' => 'nullable|string|max:255',
            'last_name' => 'nullable|string|max:255',
            'email' => 'nullable|email|unique:users,email,' . $this->id,
            'password' => 'nullable|string|max:255|min:8',
        ];

        return $rules;
    }

    public function messages()
    {
        return [
            'first_name.string' => 'The first name must be a valid string.',
            'first_name.max' => 'The first name cannot be greater than 255 characters.',

            'middle_name.string' => 'The middle name must be a valid string.',
            'middle_name.max' => 'The middle name cannot be greater than 255 characters.',

            'last_name.string' => 'The last name must be a valid string.',
            'last_name.max' => 'The last name cannot be greater than 255 characters.',

            'email.email' => 'Please enter a valid email address.',
            'email.unique' => 'This email address is already registered.',

            'password.string' => 'The password must be a valid string.',
            'password.max' => 'The password cannot be greater than 255 characters.',
            'password.min' => 'The password must be at least 8 characters.',
        ];
    }
}
