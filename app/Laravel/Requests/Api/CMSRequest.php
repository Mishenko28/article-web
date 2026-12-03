<?php

namespace App\Laravel\Requests\Api;

use App\Laravel\Requests\ApiRequestManager;

class CMSRequest extends ApiRequestManager
{
    public function rules()
    {
        $rules = [
            'section' => "required|string|max:255",
            'content' => "required|string|max:20000",
            'page' => "required|string|max:255",
        ];


        return $rules;
    }

    public function messages()
    {
        return [
            'section.required' => 'Section is required.',
            'section.string'   => 'Section must be a valid text.',
            'section.max'      => 'Section may not be greater than 255 characters.',

            'content.required' => 'Content is required.',
            'content.string'   => 'Content must be a valid text.',
            'content.max'      => 'Content may not be greater than 20,000 characters.',

            'page.required' => 'Page is required.',
            'page.string'   => 'Page must be a valid text.',
            'page.max'      => 'Page may not be greater than 255 characters.',
        ];
    }
}
