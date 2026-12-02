@extends('backoffice._layouts.main')

@section('page-content')
    @php
        $cms = $variables->pluck('content', 'section')->all();
    @endphp

    <div class="container-lg">
        @include('backoffice._components.page-guide', [
            'guide_title' => 'Editing the Contact page',
            'guide_text' =>
                'This content appears on the public Contact page. Visitors use these details to reach the site team. Leave a field empty to use the built-in default.',
            'guide_link' => route('web.contact'),
            'guide_link_label' => 'View public site',
        ])

        <div class="accordion">
            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed text-primary" type="button" data-bs-toggle="collapse"
                        data-bs-target="#panel-hero-section" aria-expanded="false" aria-controls="panel-hero-section">
                        Hero Section
                    </button>
                </h2>
                <div id="panel-hero-section" class="accordion-collapse collapse">
                    <div class="accordion-body">
                        <p class="mb-3 text-muted small">The first thing visitors see at the top of your Contact page.</p>

                        <form method="POST" enctype="multipart/form-data">
                            @csrf

                            <div class="mb-3">
                                <label class="form-label" for="contact-title">Title</label>
                                <div id="editor-contact-title">
                                    <textarea class="form-control editor" name="title" id="contact-title" aria-describedby="help-contact-title">{{ old('title', $cms['title'] ?? '') }}</textarea>
                                </div>
                                @include('backoffice._components.field-error', ['field' => 'title'])
                                <div id="help-contact-title" class="form-text">Main headline.</div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label" for="contact-subtitle">Subtitle</label>
                                <div id="editor-contact-subtitle">
                                    <textarea class="form-control editor" name="subtitle" id="contact-subtitle" aria-describedby="help-contact-subtitle">{{ old('subtitle', $cms['subtitle'] ?? '') }}</textarea>
                                </div>
                                @include('backoffice._components.field-error', ['field' => 'subtitle'])
                                <div id="help-contact-subtitle" class="form-text">One supporting line shown under the
                                    headline.</div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label" for="contact-description">Description</label>
                                <div id="editor-contact-description">
                                    <textarea class="form-control editor" name="description" id="contact-description"
                                        aria-describedby="help-contact-description">{{ old('description', $cms['description'] ?? '') }}</textarea>
                                </div>
                                @include('backoffice._components.field-error', ['field' => 'description'])
                                <div id="help-contact-description" class="form-text">Shown below the subtitle.</div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label" for="contact-button-text">Button Text</label>
                                <input type="text" class="form-control @error('button_text') is-invalid @enderror" name="button_text" id="contact-button-text"
                                    aria-describedby="help-contact-button-text"
                                    value="{{ old('button_text', $cms['button_text'] ?? '') }}" />
                                @include('backoffice._components.field-error', ['field' => 'button_text'])
                                <div id="help-contact-button-text" class="form-text">Label for the hero button.</div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label" for="contact-hero-image">Hero Image</label>
                                <input type="file" class="form-control @error('hero_image') is-invalid @enderror"
                                    name="hero_image" id="contact-hero-image" accept="image/*"
                                    aria-describedby="help-contact-hero-image" />
                                @include('backoffice._components.field-error', ['field' => 'hero_image'])
                                <div id="help-contact-hero-image" class="form-text">
                                    Upload a hero image. Leave empty to use the default.
                                </div>
                                @if (filled($cms['hero_image'] ?? null))
                                    <div class="mt-2">
                                        <img src="{{ asset('storage/' . $cms['hero_image']) }}" alt="current hero image"
                                            class="rounded border" style="max-height: 160px;">
                                    </div>
                                @endif
                                <div class="mt-2 form-check">
                                    <input class="form-check-input" type="checkbox" name="remove_hero_image" value="1"
                                        id="contact-remove-hero-image">
                                    <label class="form-check-label small" for="contact-remove-hero-image">
                                        Remove current image (use default)
                                    </label>
                                </div>
                            </div>

                            <button class="btn btn-primary">Save Hero Section</button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed text-primary" type="button" data-bs-toggle="collapse"
                        data-bs-target="#panel-form" aria-expanded="false" aria-controls="panel-form">
                        Message Form
                    </button>
                </h2>
                <div id="panel-form" class="accordion-collapse collapse">
                    <div class="accordion-body">
                        <form method="POST">
                            @csrf

                            <div class="mb-3">
                                <label class="form-label" for="form_heading">Heading</label>
                                <div id="editor-form_heading">
                                    <textarea class="form-control editor" name="form_heading" id="form_heading" aria-describedby="help-form-heading">{{ old('form_heading', $cms['form_heading'] ?? '') }}</textarea>
                                </div>
                                @include('backoffice._components.field-error', ['field' => 'form_heading'])
                                <div id="help-form-heading" class="form-text">Heading for the message form.</div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label" for="contact-form-submit">Submit Button Text</label>
                                <input type="text" class="form-control @error('form_submit_text') is-invalid @enderror" name="form_submit_text"
                                    id="contact-form-submit" aria-describedby="help-contact-form-submit"
                                    value="{{ old('form_submit_text', $cms['form_submit_text'] ?? '') }}" />
                                @include('backoffice._components.field-error', ['field' => 'form_submit_text'])
                                <div id="help-contact-form-submit" class="form-text">Label for the form submit button.
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label" for="contact-form-note">Note</label>
                                <div id="editor-contact-form-note">
                                    <textarea class="form-control editor" name="form_note" id="contact-form-note"
                                        aria-describedby="help-contact-form-note">{{ old('form_note', $cms['form_note'] ?? '') }}</textarea>
                                </div>
                                @include('backoffice._components.field-error', ['field' => 'form_note'])
                                <div id="help-contact-form-note" class="form-text">Small note shown under the submit
                                    button.</div>
                            </div>

                            <button class="btn btn-primary">Save Message Form</button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed text-primary" type="button" data-bs-toggle="collapse"
                        data-bs-target="#panel-contact-us" aria-expanded="false" aria-controls="panel-contact-us">
                        Contact Details
                    </button>
                </h2>
                <div id="panel-contact-us" class="accordion-collapse collapse">
                    <div class="accordion-body">
                        <form method="POST">
                            @csrf

                            <div class="mb-3">
                                <label class="form-label" for="contact_heading">Heading</label>
                                <div id="editor-contact_heading">
                                    <textarea class="form-control editor" name="contact_heading" id="contact_heading"
                                        aria-describedby="help-contact-heading">{{ old('contact_heading', $cms['contact_heading'] ?? '') }}</textarea>
                                </div>
                                @include('backoffice._components.field-error', ['field' => 'contact_heading'])
                                <div id="help-contact-heading" class="form-text">Heading for the contact details block.
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-sm-6 mb-3">
                                    <label class="form-label" for="contact-email-label">Email Label</label>
                                    <input type="text" class="form-control @error('email_label') is-invalid @enderror" name="email_label"
                                        id="contact-email-label" aria-describedby="help-contact-email-label"
                                        value="{{ old('email_label', $cms['email_label'] ?? '') }}" />
                                    @include('backoffice._components.field-error', ['field' => 'email_label'])
                                    <div id="help-contact-email-label" class="form-text">Label shown above the email
                                        address.</div>
                                </div>
                                <div class="col-sm-6 mb-3">
                                    <label class="form-label" for="contact-email">Email</label>
                                    <input type="text" class="form-control @error('email') is-invalid @enderror" name="email" id="contact-email"
                                        aria-describedby="help-contact-email"
                                        value="{{ old('email', $cms['email'] ?? '') }}" />
                                    @include('backoffice._components.field-error', ['field' => 'email'])
                                    <div id="help-contact-email" class="form-text">e.g. hello@blogs.ph</div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-sm-6 mb-3">
                                    <label class="form-label" for="contact-telephone-label">Telephone Label</label>
                                    <input type="text" class="form-control @error('telephone_label') is-invalid @enderror" name="telephone_label"
                                        id="contact-telephone-label" aria-describedby="help-contact-telephone-label"
                                        value="{{ old('telephone_label', $cms['telephone_label'] ?? '') }}" />
                                    @include('backoffice._components.field-error', ['field' => 'telephone_label'])
                                    <div id="help-contact-telephone-label" class="form-text">Label shown above the
                                        telephone number.</div>
                                </div>
                                <div class="col-sm-6 mb-3">
                                    <label class="form-label" for="contact-telephone">Telephone</label>
                                    <input type="text" class="form-control @error('telephone') is-invalid @enderror" name="telephone" id="contact-telephone"
                                        aria-describedby="help-contact-telephone"
                                        value="{{ old('telephone', $cms['telephone'] ?? '') }}" />
                                    @include('backoffice._components.field-error', ['field' => 'telephone'])
                                    <div id="help-contact-telephone" class="form-text">e.g. +63 987 654 3210</div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-sm-6 mb-3">
                                    <label class="form-label" for="contact-address-label">Address Label</label>
                                    <input type="text" class="form-control @error('address_label') is-invalid @enderror" name="address_label"
                                        id="contact-address-label" aria-describedby="help-contact-address-label"
                                        value="{{ old('address_label', $cms['address_label'] ?? '') }}" />
                                    @include('backoffice._components.field-error', ['field' => 'address_label'])
                                    <div id="help-contact-address-label" class="form-text">Label shown above the address.
                                    </div>
                                </div>
                                <div class="col-sm-6 mb-3">
                                    <label class="form-label" for="contact-address">Address</label>
                                    <input type="text" class="form-control @error('address') is-invalid @enderror" name="address" id="contact-address"
                                        aria-describedby="help-contact-address"
                                        value="{{ old('address', $cms['address'] ?? '') }}" />
                                    @include('backoffice._components.field-error', ['field' => 'address'])
                                    <div id="help-contact-address" class="form-text">Complete office or mailing address.
                                    </div>
                                </div>
                            </div>

                            <button class="btn btn-primary">Save Contact Details</button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed text-primary" type="button" data-bs-toggle="collapse"
                        data-bs-target="#panel-follow-us" aria-expanded="false" aria-controls="panel-follow-us">
                        Follow Us
                    </button>
                </h2>
                <div id="panel-follow-us" class="accordion-collapse collapse">
                    <div class="accordion-body">
                        <form method="POST">
                            @csrf

                            <div class="row">
                                <div class="col-6 mb-3">
                                    <label for="contact-twitter" class="form-label">X | Twitter</label>
                                    <input type="text" class="form-control @error('twitter') is-invalid @enderror" name="twitter" id="contact-twitter"
                                        aria-describedby="help-contact-twitter"
                                        value="{{ old('twitter', $cms['twitter'] ?? '') }}" />
                                    @include('backoffice._components.field-error', ['field' => 'twitter'])
                                    <div id="help-contact-twitter" class="form-text">Full URL starting with https://</div>
                                </div>

                                <div class="col-6 mb-3">
                                    <label for="contact-instagram" class="form-label">Instagram</label>
                                    <input type="text" class="form-control @error('instagram') is-invalid @enderror" name="instagram" id="contact-instagram"
                                        aria-describedby="help-contact-instagram"
                                        value="{{ old('instagram', $cms['instagram'] ?? '') }}" />
                                    @include('backoffice._components.field-error', ['field' => 'instagram'])
                                    <div id="help-contact-instagram" class="form-text">Full URL starting with https://
                                    </div>
                                </div>

                                <div class="col-6 mb-3">
                                    <label for="contact-linkedin" class="form-label">LinkedIn</label>
                                    <input type="text" class="form-control @error('linkedin') is-invalid @enderror" name="linkedin" id="contact-linkedin"
                                        aria-describedby="help-contact-linkedin"
                                        value="{{ old('linkedin', $cms['linkedin'] ?? '') }}" />
                                    @include('backoffice._components.field-error', ['field' => 'linkedin'])
                                    <div id="help-contact-linkedin" class="form-text">Full URL starting with https://
                                    </div>
                                </div>

                                <div class="col-6 mb-3">
                                    <label for="contact-facebook" class="form-label">Facebook</label>
                                    <input type="text" class="form-control @error('facebook') is-invalid @enderror" name="facebook" id="contact-facebook"
                                        aria-describedby="help-contact-facebook"
                                        value="{{ old('facebook', $cms['facebook'] ?? '') }}" />
                                    @include('backoffice._components.field-error', ['field' => 'facebook'])
                                    <div id="help-contact-facebook" class="form-text">Full URL starting with https://
                                    </div>
                                </div>
                            </div>
                            <button class="btn btn-primary">Save Social Links</button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed text-primary" type="button" data-bs-toggle="collapse"
                        data-bs-target="#panel-office-hours" aria-expanded="false" aria-controls="panel-office-hours">
                        Office Hours
                    </button>
                </h2>
                <div id="panel-office-hours" class="accordion-collapse collapse">
                    <div class="accordion-body">
                        <form method="POST">
                            @csrf

                            <div class="mb-3">
                                <label class="form-label" for="contact-office-hours">Office Hours</label>
                                <div id="editor-contact-office-hours">
                                    <textarea class="form-control editor" name="office_hours" id="contact-office-hours"
                                        aria-describedby="help-contact-office-hours">{{ old('office_hours', $cms['office_hours'] ?? '') }}</textarea>
                                </div>
                                @include('backoffice._components.field-error', ['field' => 'office_hours'])
                                <div id="help-contact-office-hours" class="form-text">e.g. Mon–Fri, 9:00 AM–6:00 PM</div>
                            </div>

                            <button class="btn btn-primary">Save Office Hours</button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed text-primary" type="button" data-bs-toggle="collapse"
                        data-bs-target="#panel-faq" aria-expanded="false" aria-controls="panel-faq">
                        FAQ
                    </button>
                </h2>
                <div id="panel-faq" class="accordion-collapse collapse">
                    <div class="accordion-body">
                        <form method="POST">
                            @csrf

                            <div class="mb-3">
                                <label class="form-label" for="faq_title">Title</label>
                                <div id="editor-faq_title">
                                    <textarea class="form-control editor" name="faq_title" id="faq_title" aria-describedby="help-faq-title">{{ old('faq_title', $cms['faq_title'] ?? '') }}</textarea>
                                </div>
                                @include('backoffice._components.field-error', ['field' => 'faq_title'])
                                <div id="help-faq-title" class="form-text">Small label shown above the FAQ heading.</div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label" for="faq_heading">Heading</label>
                                <div id="editor-faq_heading">
                                    <textarea class="form-control editor" name="faq_heading" id="faq_heading" aria-describedby="help-faq-heading">{{ old('faq_heading', $cms['faq_heading'] ?? '') }}</textarea>
                                </div>
                                @include('backoffice._components.field-error', ['field' => 'faq_heading'])
                                <div id="help-faq-heading" class="form-text">Heading for the FAQ section.</div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label" for="contact-faq-description">Description</label>
                                <div id="editor-contact-faq-description">
                                    <textarea class="form-control editor" name="faq_description" id="contact-faq-description"
                                        aria-describedby="help-contact-faq-description">{{ old('faq_description', $cms['faq_description'] ?? '') }}</textarea>
                                </div>
                                @include('backoffice._components.field-error', ['field' => 'faq_description'])
                                <div id="help-contact-faq-description" class="form-text">
                                    Supporting paragraph shown under the FAQ heading.
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-sm-6 mb-3">
                                    <label class="form-label" for="contact-faq-button-text">Button Text</label>
                                    <input type="text" class="form-control @error('faq_button_text') is-invalid @enderror" name="faq_button_text"
                                        id="contact-faq-button-text" aria-describedby="help-contact-faq-button-text"
                                        value="{{ old('faq_button_text', $cms['faq_button_text'] ?? '') }}" />
                                    @include('backoffice._components.field-error', ['field' => 'faq_button_text'])
                                    <div id="help-contact-faq-button-text" class="form-text">Label for the FAQ button.
                                    </div>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Questions</label>
                                <div class="mb-2 form-text">Fill in up to 5 questions. Leave a row blank to skip it.</div>
                                @for ($i = 1; $i <= 5; $i++)
                                    <div class="p-3 mb-2 border rounded">
                                        <div class="mb-2 text-muted small">Question {{ $i }}</div>
                                        <div class="row g-2">
                                            <div class="col-md-5">
                                                <input type="text" class="form-control @error("faq{$i}_question") is-invalid @enderror"
                                                    name="faq{{ $i }}_question"
                                                    value="{{ old("faq{$i}_question", $cms["faq{$i}_question"] ?? '') }}"
                                                    placeholder="Question" />
                                                @include('backoffice._components.field-error', ['field' => "faq{$i}_question"])
                                            </div>
                                            <div class="col-md-7">
                                                <input type="text" class="form-control @error("faq{$i}_answer") is-invalid @enderror"
                                                    name="faq{{ $i }}_answer"
                                                    value="{{ old("faq{$i}_answer", $cms["faq{$i}_answer"] ?? '') }}"
                                                    placeholder="Answer" />
                                                @include('backoffice._components.field-error', ['field' => "faq{$i}_answer"])
                                            </div>
                                        </div>
                                    </div>
                                @endfor
                            </div>

                            <button class="mt-3 btn btn-primary">Save FAQ</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('page-scripts')
    @include('backoffice.cms.editor-scripts')
@endsection
