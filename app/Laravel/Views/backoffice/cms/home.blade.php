@extends('backoffice._layouts.main')

@section('page-content')
    @php
        $cms = $variables->pluck('content', 'section')->all();
    @endphp

    <div class="container-lg">
        @include('backoffice._components.page-guide', [
            'guide_title' => 'Editing the Home page',
            'guide_text' =>
                'This content appears on the public Home page. Open a section below, make your changes, then save. Changes go live right away. Leave a field empty to use the built-in default.',
            'guide_link' => route('web.home'),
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
                        <p class="mb-3 text-muted small">The first thing visitors see at the top of your Home page.</p>

                        <form method="POST" enctype="multipart/form-data">
                            @csrf

                            <div class="mb-3">
                                <label class="form-label" for="home-title">Title</label>
                                <div id="editor-home-title">
                                    <textarea class="form-control editor" name="title" id="home-title" aria-describedby="help-home-title">{{ old('title', $cms['title'] ?? '') }}</textarea>
                                </div>
                                @include('backoffice._components.field-error', ['field' => 'title'])
                                <div id="help-home-title" class="form-text">Main headline.</div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label" for="home-subtitle">Subtitle</label>
                                <div id="editor-home-subtitle">
                                    <textarea class="form-control editor" name="subtitle" id="home-subtitle" aria-describedby="help-home-subtitle">{{ old('subtitle', $cms['subtitle'] ?? '') }}</textarea>
                                </div>
                                @include('backoffice._components.field-error', ['field' => 'subtitle'])
                                <div id="help-home-subtitle" class="form-text">One supporting line shown under the headline.
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label" for="home-description">Description</label>
                                <div id="editor-home-description">
                                    <textarea class="form-control editor" name="description" id="home-description" aria-describedby="help-home-description">{{ old('description', $cms['description'] ?? '') }}</textarea>
                                </div>
                                @include('backoffice._components.field-error', ['field' => 'description'])
                                <div id="help-home-description" class="form-text">Shown below the subtitle.</div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label" for="home-button-text">Button Text</label>
                                <input type="text" class="form-control @error('button_text') is-invalid @enderror"
                                    name="button_text" id="home-button-text" aria-describedby="help-home-button-text"
                                    value="{{ old('button_text', $cms['button_text'] ?? '') }}" />
                                @include('backoffice._components.field-error', ['field' => 'button_text'])
                                <div id="help-home-button-text" class="form-text">Label for the hero button.</div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label" for="home-hero-image">Hero Image</label>
                                <input type="file" class="form-control @error('hero_image') is-invalid @enderror"
                                    name="hero_image" id="home-hero-image" accept="image/*"
                                    aria-describedby="help-home-hero-image" />
                                @include('backoffice._components.field-error', ['field' => 'hero_image'])
                                <div id="help-home-hero-image" class="form-text">
                                    Upload a hero image. Leave empty to use the default.
                                </div>
                                @if (filled($cms['hero_image'] ?? null))
                                    <div class="mt-2">
                                        <img src="{{ asset('storage/' . $cms['hero_image']) }}" alt="current hero image"
                                            class="rounded border" style="max-height: 160px;">
                                    </div>
                                    <div class="mt-2 form-check">
                                        <input class="form-check-input" type="checkbox" name="remove_hero_image"
                                            value="1" id="home-remove-hero-image">
                                        <label class="form-check-label small" for="home-remove-hero-image">
                                            Remove current image (use default)
                                        </label>
                                    </div>
                                @endif
                            </div>

                            <button class="btn btn-primary">Save Hero Section</button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed text-primary" type="button" data-bs-toggle="collapse"
                        data-bs-target="#panel-topics" aria-expanded="false" aria-controls="panel-topics">
                        Explore Topics
                    </button>
                </h2>
                <div id="panel-topics" class="accordion-collapse collapse">
                    <div class="accordion-body">
                        <form method="POST">
                            @csrf

                            <div class="mb-3">
                                <label class="form-label" for="topics_title">Title</label>
                                <div id="editor-topics_title">
                                    <textarea class="form-control editor" name="topics_title" id="topics_title" aria-describedby="help-topics-title">{{ old('topics_title', $cms['topics_title'] ?? '') }}</textarea>
                                </div>
                                @include('backoffice._components.field-error', ['field' => 'topics_title'])
                                <div id="help-topics-title" class="form-text">
                                    Small label shown above the topics heading.
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label" for="topics_heading">Heading</label>
                                <div id="editor-topics_heading">
                                    <textarea class="form-control editor" name="topics_heading" id="topics_heading"
                                        aria-describedby="help-topics-heading">{{ old('topics_heading', $cms['topics_heading'] ?? '') }}</textarea>
                                </div>
                                @include('backoffice._components.field-error', [
                                    'field' => 'topics_heading',
                                ])
                                <div id="help-topics-heading" class="form-text">
                                    Heading for the Explore Topics section.
                                </div>
                            </div>

                            <button class="mt-3 btn btn-primary">Save Topics</button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed text-primary" type="button" data-bs-toggle="collapse"
                        data-bs-target="#panel-newsletter" aria-expanded="false" aria-controls="panel-newsletter">
                        Newsletter
                    </button>
                </h2>
                <div id="panel-newsletter" class="accordion-collapse collapse">
                    <div class="accordion-body">
                        <form method="POST">
                            @csrf

                            <div class="mb-3">
                                <label class="form-label" for="newsletter_title">Title</label>
                                <div id="editor-newsletter_title">
                                    <textarea class="form-control editor" name="newsletter_title" id="newsletter_title"
                                        aria-describedby="help-newsletter-title">{{ old('newsletter_title', $cms['newsletter_title'] ?? '') }}</textarea>
                                </div>
                                @include('backoffice._components.field-error', [
                                    'field' => 'newsletter_title',
                                ])
                                <div id="help-newsletter-title" class="form-text">
                                    Small label shown above the newsletter heading.
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label" for="newsletter_heading">Heading</label>
                                <div id="editor-newsletter_heading">
                                    <textarea class="form-control editor" name="newsletter_heading" id="newsletter_heading"
                                        aria-describedby="help-newsletter-heading">{{ old('newsletter_heading', $cms['newsletter_heading'] ?? '') }}</textarea>
                                </div>
                                @include('backoffice._components.field-error', [
                                    'field' => 'newsletter_heading',
                                ])
                                <div id="help-newsletter-heading" class="form-text">
                                    Heading for the newsletter block.
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label" for="newsletter_description">Description</label>
                                <div id="editor-newsletter_description">
                                    <textarea class="form-control editor" name="newsletter_description" id="newsletter_description"
                                        aria-describedby="help-newsletter-description">{{ old('newsletter_description', $cms['newsletter_description'] ?? '') }}</textarea>
                                </div>
                                @include('backoffice._components.field-error', [
                                    'field' => 'newsletter_description',
                                ])
                                <div id="help-newsletter-description" class="form-text">
                                    Supporting paragraph shown under the newsletter heading.
                                </div>
                            </div>

                            <button class="btn btn-primary">Save Newsletter</button>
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
