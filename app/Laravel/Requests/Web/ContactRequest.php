<?php

namespace App\Laravel\Requests\Web;

use App\Laravel\Requests\RequestManager;

class ContactRequest extends RequestManager
{
    public function rules()
    {
        return [
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'subject' => 'required|string|max:255',
            'message' => 'required|string|max:5000',
        ];
    }

    public function messages()
    {
        return [
            'name.required' => 'Your name is required.',
            'name.string' => 'Your name must be a valid string.',
            'name.max' => 'Your name cannot exceed 255 characters.',

            'email.required' => 'Your email address is required.',
            'email.email' => 'Please provide a valid email address.',

            'subject.required' => 'A subject is required.',
            'subject.string' => 'The subject must be a valid string.',
            'subject.max' => 'The subject cannot exceed 255 characters.',

            'message.required' => 'A message is required.',
            'message.string' => 'The message must be a valid string.',
            'message.max' => 'The message cannot exceed 5,000 characters.',
        ];
    }
}
