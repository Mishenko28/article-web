<?php

namespace App\Laravel\Requests\Backoffice\CMS;

use App\Laravel\Requests\RequestManager;

class ContactRequest extends RequestManager
{
    public function rules()
    {
        $rules = [
            'title' => 'nullable|string|max:20000',
            'subtitle' => 'nullable|string|max:20000',
            'description' => 'nullable|string|max:20000',
            'button_text' => 'nullable|string|max:255',
            'hero_image' => 'nullable|image|mimes:jpg,jpeg,png,webp,avif|max:5120',

            'form_heading' => 'nullable|string|max:20000',
            'form_submit_text' => 'nullable|string|max:255',
            'form_note' => 'nullable|string|max:20000',

            'contact_heading' => 'nullable|string|max:20000',
            'email_label' => 'nullable|string|max:255',
            'email' => 'nullable|string|max:255',
            'telephone_label' => 'nullable|string|max:255',
            'telephone' => 'nullable|string|max:50',
            'address_label' => 'nullable|string|max:255',
            'address' => 'nullable|string|max:255',

            'twitter' => 'nullable|string|max:2048',
            'instagram' => 'nullable|string|max:2048',
            'linkedin' => 'nullable|string|max:2048',
            'facebook' => 'nullable|string|max:2048',

            'office_hours' => 'nullable|string|max:20000',

            'faq_title' => 'nullable|string|max:20000',
            'faq_heading' => 'nullable|string|max:20000',
            'faq_description' => 'nullable|string|max:20000',
            'faq_button_text' => 'nullable|string|max:255',
        ];

        foreach (range(1, 5) as $i) {
            foreach (['question', 'answer'] as $field) {
                $rules["faq{$i}_{$field}"] = 'nullable|string|max:255';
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

            'form_heading.string' => 'The form heading must be a valid string.',
            'form_heading.max' => 'The form heading cannot be greater than 20,000 characters.',

            'form_submit_text.string' => 'The submit button text must be a valid string.',
            'form_submit_text.max' => 'The submit button text cannot be greater than 255 characters.',

            'form_note.string' => 'The form note must be a valid string.',
            'form_note.max' => 'The form note cannot be greater than 20,000 characters.',

            'contact_heading.string' => 'The contact heading must be a valid string.',
            'contact_heading.max' => 'The contact heading cannot be greater than 20,000 characters.',

            'email_label.string' => 'The email label must be a valid string.',
            'email_label.max' => 'The email label cannot be greater than 255 characters.',

            'email.string' => 'The email must be a valid string.',
            'email.max' => 'The email cannot be greater than 255 characters.',

            'telephone_label.string' => 'The telephone label must be a valid string.',
            'telephone_label.max' => 'The telephone label cannot be greater than 255 characters.',

            'telephone.string' => 'The telephone must be a valid string.',
            'telephone.max' => 'The telephone cannot be greater than 50 characters.',

            'address_label.string' => 'The address label must be a valid string.',
            'address_label.max' => 'The address label cannot be greater than 255 characters.',

            'address.string' => 'The address must be a valid string.',
            'address.max' => 'The address cannot be greater than 255 characters.',

            'twitter.string' => 'The X | Twitter link must be a valid string.',
            'twitter.max' => 'The X | Twitter link cannot be greater than 2048 characters.',

            'instagram.string' => 'The Instagram link must be a valid string.',
            'instagram.max' => 'The Instagram link cannot be greater than 2048 characters.',

            'linkedin.string' => 'The LinkedIn link must be a valid string.',
            'linkedin.max' => 'The LinkedIn link cannot be greater than 2048 characters.',

            'facebook.string' => 'The Facebook link must be a valid string.',
            'facebook.max' => 'The Facebook link cannot be greater than 2048 characters.',

            'office_hours.string' => 'The office hours must be a valid string.',
            'office_hours.max' => 'The office hours cannot be greater than 20,000 characters.',

            'faq_title.string' => 'The FAQ title must be a valid string.',
            'faq_title.max' => 'The FAQ title cannot be greater than 20,000 characters.',

            'faq_heading.string' => 'The FAQ heading must be a valid string.',
            'faq_heading.max' => 'The FAQ heading cannot be greater than 20,000 characters.',

            'faq_description.string' => 'The FAQ description must be a valid string.',
            'faq_description.max' => 'The FAQ description cannot be greater than 20,000 characters.',

            'faq_button_text.string' => 'The FAQ button text must be a valid string.',
            'faq_button_text.max' => 'The FAQ button text cannot be greater than 255 characters.',
        ];

        foreach (range(1, 5) as $i) {
            foreach (['question' => 'question', 'answer' => 'answer'] as $field => $label) {
                $messages["faq{$i}_{$field}.string"] = "The FAQ {$i} {$label} must be a valid string.";
                $messages["faq{$i}_{$field}.max"] = "The FAQ {$i} {$label} cannot be greater than 255 characters.";
            }
        }

        return $messages;
    }
}
