<?php

namespace App\Laravel\Requests\Backoffice\CMS;

use App\Laravel\Requests\RequestManager;

class HomeRequest extends RequestManager
{
    public function rules()
    {
        return [
            'title' => 'nullable|string|max:20000',
            'subtitle' => 'nullable|string|max:20000',
            'description' => 'nullable|string|max:20000',
            'button_text' => 'nullable|string|max:255',
            'hero_image' => 'nullable|image|mimes:jpg,jpeg,png,webp,avif|max:5120',

            'topics_title' => 'nullable|string|max:20000',
            'topics_heading' => 'nullable|string|max:20000',

            'newsletter_title' => 'nullable|string|max:20000',
            'newsletter_heading' => 'nullable|string|max:20000',
            'newsletter_description' => 'nullable|string|max:20000',
        ];
    }

    public function messages()
    {
        return [
            'title.string' => 'The title must be a valid string.',
            'title.max' => 'The title cannot be greater than 20,000 characters.',

            'subtitle.string' => 'The subtitle must be a valid string.',
            'subtitle.max' => 'The subtitle cannot be greater than 20,000 characters.',

            'description.string' => 'The description must be a valid string.',
            'description.max' => 'The description cannot be greater than 20,000 characters.',

            'button_text.string' => 'The button text must be a valid string.',
            'button_text.max' => 'The button text cannot be greater than 255 characters.',

            'hero_image.image' => 'The hero image must be an image file.',
            'hero_image.mimes' => 'The hero image must be a jpg, jpeg, png, webp, or avif file.',
            'hero_image.max' => 'The hero image cannot be larger than 5 MB.',

            'topics_title.string' => 'The topics title must be a valid string.',
            'topics_title.max' => 'The topics title cannot be greater than 20,000 characters.',

            'topics_heading.string' => 'The topics heading must be a valid string.',
            'topics_heading.max' => 'The topics heading cannot be greater than 20,000 characters.',

            'newsletter_title.string' => 'The newsletter title must be a valid string.',
            'newsletter_title.max' => 'The newsletter title cannot be greater than 20,000 characters.',

            'newsletter_heading.string' => 'The newsletter heading must be a valid string.',
            'newsletter_heading.max' => 'The newsletter heading cannot be greater than 20,000 characters.',

            'newsletter_description.string' => 'The newsletter description must be a valid string.',
            'newsletter_description.max' => 'The newsletter description cannot be greater than 20,000 characters.',
        ];
    }
}
