<?php

namespace App\Laravel\Requests\Backoffice\CMS;

use App\Laravel\Requests\RequestManager;

class AboutRequest extends RequestManager
{
    public function rules()
    {
        $rules = [
            'title' => 'nullable|string|max:20000',
            'subtitle' => 'nullable|string|max:20000',
            'description' => 'nullable|string|max:20000',
            'button_text' => 'nullable|string|max:255',
            'hero_image' => 'nullable|image|mimes:jpg,jpeg,png,webp,avif|max:5120',

            'mission' => 'nullable|string|max:20000',
            'vision' => 'nullable|string|max:20000',

            'article_published' => 'nullable|string|max:20000',
            'registered_users' => 'nullable|string|max:20000',
            'letter_subscribers' => 'nullable|string|max:20000',
            'founded_in' => 'nullable|string|max:20000',

            'story_title' => 'nullable|string|max:20000',
            'story_heading' => 'nullable|string|max:20000',
            'story_paragraph_1' => 'nullable|string|max:20000',
            'story_paragraph_2' => 'nullable|string|max:20000',

            'values_title' => 'nullable|string|max:20000',
            'values_heading' => 'nullable|string|max:20000',

            'cta_title' => 'nullable|string|max:20000',
            'cta_heading' => 'nullable|string|max:20000',
            'cta_description' => 'nullable|string|max:20000',
            'cta_button_text' => 'nullable|string|max:255',
        ];

        foreach (range(1, 5) as $i) {
            foreach (['year', 'title', 'text'] as $field) {
                $rules["milestone{$i}_{$field}"] = 'nullable|string|max:255';
            }
        }

        foreach (range(1, 4) as $i) {
            foreach (['icon', 'title', 'text'] as $field) {
                $rules["value{$i}_{$field}"] = 'nullable|string|max:255';
            }
        }

        return $rules;
    }

    public function messages()
    {
        $messages = [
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

            'mission.string' => 'The mission must be a valid string.',
            'mission.max' => 'The mission cannot be greater than 20,000 characters.',

            'vision.string' => 'The vision must be a valid string.',
            'vision.max' => 'The vision cannot be greater than 20,000 characters.',

            'article_published.string' => 'The article published value must be a valid string.',
            'article_published.max' => 'The article published value cannot be greater than 20,000 characters.',

            'registered_users.string' => 'The registered users value must be a valid string.',
            'registered_users.max' => 'The registered users value cannot be greater than 20,000 characters.',

            'letter_subscribers.string' => 'The letter subscribers value must be a valid string.',
            'letter_subscribers.max' => 'The letter subscribers value cannot be greater than 20,000 characters.',

            'founded_in.string' => 'The founded in value must be a valid string.',
            'founded_in.max' => 'The founded in value cannot be greater than 20,000 characters.',

            'story_title.string' => 'The story title must be a valid string.',
            'story_title.max' => 'The story title cannot be greater than 20,000 characters.',

            'story_heading.string' => 'The story heading must be a valid string.',
            'story_heading.max' => 'The story heading cannot be greater than 20,000 characters.',

            'story_paragraph_1.string' => 'The first story paragraph must be a valid string.',
            'story_paragraph_1.max' => 'The first story paragraph cannot be greater than 20,000 characters.',

            'story_paragraph_2.string' => 'The second story paragraph must be a valid string.',
            'story_paragraph_2.max' => 'The second story paragraph cannot be greater than 20,000 characters.',

            'values_title.string' => 'The values title must be a valid string.',
            'values_title.max' => 'The values title cannot be greater than 20,000 characters.',

            'values_heading.string' => 'The values heading must be a valid string.',
            'values_heading.max' => 'The values heading cannot be greater than 20,000 characters.',

            'cta_title.string' => 'The CTA title must be a valid string.',
            'cta_title.max' => 'The CTA title cannot be greater than 20,000 characters.',

            'cta_heading.string' => 'The CTA heading must be a valid string.',
            'cta_heading.max' => 'The CTA heading cannot be greater than 20,000 characters.',

            'cta_description.string' => 'The CTA description must be a valid string.',
            'cta_description.max' => 'The CTA description cannot be greater than 20,000 characters.',

            'cta_button_text.string' => 'The CTA button text must be a valid string.',
            'cta_button_text.max' => 'The CTA button text cannot be greater than 255 characters.',
        ];

        foreach (range(1, 5) as $i) {
            foreach (['year' => 'year', 'title' => 'title', 'text' => 'description'] as $field => $label) {
                $messages["milestone{$i}_{$field}.string"] = "The milestone {$i} {$label} must be a valid string.";
                $messages["milestone{$i}_{$field}.max"] = "The milestone {$i} {$label} cannot be greater than 255 characters.";
            }
        }

        foreach (range(1, 4) as $i) {
            foreach (['icon' => 'icon', 'title' => 'title', 'text' => 'description'] as $field => $label) {
                $messages["value{$i}_{$field}.string"] = "The value {$i} {$label} must be a valid string.";
                $messages["value{$i}_{$field}.max"] = "The value {$i} {$label} cannot be greater than 255 characters.";
            }
        }

        return $messages;
    }
}
