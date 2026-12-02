<?php

namespace App\Laravel\Requests\Backoffice\CMS;

use App\Laravel\Requests\RequestManager;

class ArticlesRequest extends RequestManager
{
    public function rules()
    {
        return [
            'newsletter_title' => 'nullable|string|max:20000',
            'newsletter_heading' => 'nullable|string|max:20000',
            'newsletter_description' => 'nullable|string|max:20000',
        ];
    }

    public function messages()
    {
        return [
            'newsletter_title.string' => 'The newsletter title must be a valid string.',
            'newsletter_title.max' => 'The newsletter title cannot be greater than 20,000 characters.',

            'newsletter_heading.string' => 'The newsletter heading must be a valid string.',
            'newsletter_heading.max' => 'The newsletter heading cannot be greater than 20,000 characters.',

            'newsletter_description.string' => 'The newsletter description must be a valid string.',
            'newsletter_description.max' => 'The newsletter description cannot be greater than 20,000 characters.',
        ];
    }
}
