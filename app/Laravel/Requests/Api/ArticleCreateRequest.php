<?php

namespace App\Laravel\Requests\Api;

use App\Laravel\Enums\Category;
use App\Laravel\Requests\ApiRequestManager;

class ArticleCreateRequest extends ApiRequestManager
{
    public function rules()
    {
        return [
            'name' => 'required|string|max:255',
            'category' => 'required|string|in:' . implode(',', Category::values()),
            'description' => 'nullable|string|max:500',
            'content' => 'required|string|min:20',
            'cover_image' => 'nullable|image|mimes:jpeg,jpg,png,webp|max:5120',
            'read_time' => 'nullable|integer|min:1|max:120',
        ];
    }

    public function messages()
    {
        return [
            'name.required' => 'The article title is required.',
            'name.string'   => 'The article title must be a valid string.',
            'name.max'      => 'The article title cannot be greater than 255 characters.',

            'category.required' => 'Please choose a category.',
            'category.string'   => 'The category must be a valid string.',
            'category.in'       => 'Please choose a valid category. [' . implode(', ', Category::values()) . ']',

            'description.string' => 'The summary must be a valid string.',
            'description.max'    => 'The summary cannot be greater than 500 characters.',

            'content.required' => 'The article content is required.',
            'content.string'   => 'The article content must be a valid string.',
            'content.min'      => 'The article content must be at least 20 characters.',

            'cover_image.image'    => 'The cover must be an image.',
            'cover_image.mimes'    => 'The cover must be a JPEG, PNG, or WebP image.',
            'cover_image.max'      => 'The cover image cannot be greater than 5MB.',
            'cover_image.uploaded' => 'The cover image failed to upload. Please try again with a smaller file.',

            'read_time.integer' => 'The read time must be a number of minutes.',
            'read_time.min'     => 'The read time must be at least 1 minute.',
            'read_time.max'     => 'The read time cannot be greater than 120 minutes.',
        ];
    }
}
