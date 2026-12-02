@extends('backoffice._layouts.main')

@section('page-content')
    @php
        $cms = $variables->pluck('content', 'section')->all();
    @endphp

    <div class="container-lg">
        @include('backoffice._components.page-guide', [
            'guide_title' => 'Editing the About page',
            'guide_text' =>
                'This content appears on the public About page. Open a section below, make your changes, then save each section separately. Leave a field empty to use the built-in default.',
            'guide_link' => route('web.about'),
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
                        <p class="mb-3 text-muted small">The first thing visitors see at the top of your About page.</p>

                        <form method="POST" enctype="multipart/form-data">
                            @csrf

                            <div class="mb-3">
                                <label class="form-label" for="about-title">Title</label>
                                <div id="editor-about-title">
                                    <textarea class="form-control editor" name="title" id="about-title" aria-describedby="help-about-title">{{ old('title', $cms['title'] ?? '') }}</textarea>
                                </div>
                                @include('backoffice._components.field-error', ['field' => 'title'])
                                <div id="help-about-title" class="form-text">Main headline.</div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label" for="about-subtitle">Subtitle</label>
                                <div id="editor-about-subtitle">
                                    <textarea class="form-control editor" name="subtitle" id="about-subtitle" aria-describedby="help-about-subtitle">{{ old('subtitle', $cms['subtitle'] ?? '') }}</textarea>
                                </div>
                                @include('backoffice._components.field-error', ['field' => 'subtitle'])
                                <div id="help-about-subtitle" class="form-text">
                                    One supporting line shown under the headline.
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label" for="about-description">Description</label>
                                <div id="editor-about-description">
                                    <textarea class="form-control editor" name="description" id="about-description"
                                        aria-describedby="help-about-description">{{ old('description', $cms['description'] ?? '') }}</textarea>
                                </div>
                                @include('backoffice._components.field-error', ['field' => 'description'])
                                <div id="help-about-description" class="form-text">Shown below the subtitle.</div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label" for="about-button-text">Button Text</label>
                                <input type="text" class="form-control @error('button_text') is-invalid @enderror" name="button_text" id="about-button-text"
                                    aria-describedby="help-about-button-text"
                                    value="{{ old('button_text', $cms['button_text'] ?? '') }}" />
                                @include('backoffice._components.field-error', ['field' => 'button_text'])
                                <div id="help-about-button-text" class="form-text">Label for the hero button.</div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label" for="about-hero-image">Hero Image</label>
                                <input type="file" class="form-control @error('hero_image') is-invalid @enderror"
                                    name="hero_image" id="about-hero-image" accept="image/*"
                                    aria-describedby="help-about-hero-image" />
                                @include('backoffice._components.field-error', ['field' => 'hero_image'])
                                <div id="help-about-hero-image" class="form-text">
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
                                        id="about-remove-hero-image">
                                    <label class="form-check-label small" for="about-remove-hero-image">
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
                        data-bs-target="#panel-mission-vision" aria-expanded="false" aria-controls="panel-mission-vision">
                        Mission & Vision
                    </button>
                </h2>
                <div id="panel-mission-vision" class="accordion-collapse collapse">
                    <div class="accordion-body">
                        <form method="POST">
                            @csrf

                            <div class="mb-3">
                                <label class="form-label" for="about-mission">Our Mission</label>
                                <div id="editor-about-mission">
                                    <textarea class="form-control editor" name="mission" id="about-mission" aria-describedby="help-about-mission">{{ old('mission', $cms['mission'] ?? '') }}</textarea>
                                </div>
                                @include('backoffice._components.field-error', ['field' => 'mission'])
                                <div id="help-about-mission" class="form-text">
                                    One or two sentences describing your purpose.
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label" for="about-vision">Our Vision</label>
                                <div id="editor-about-vision">
                                    <textarea class="form-control editor" name="vision" id="about-vision" aria-describedby="help-about-vision">{{ old('vision', $cms['vision'] ?? '') }}</textarea>
                                </div>
                                @include('backoffice._components.field-error', ['field' => 'vision'])
                                <div id="help-about-vision" class="form-text">
                                    One or two sentences describing your goal.
                                </div>
                            </div>

                            <button class="btn btn-primary">Save Mission & Vision</button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed text-primary" type="button" data-bs-toggle="collapse"
                        data-bs-target="#panel-statistics" aria-expanded="false" aria-controls="panel-statistics">
                        Statistics
                    </button>
                </h2>
                <div id="panel-statistics" class="accordion-collapse collapse">
                    <div class="accordion-body">
                        <p class="mb-3 text-muted small">The numbers shown in the stats strip on your About page.</p>

                        <form method="POST">
                            @csrf

                            @foreach ([['key' => 'article_published', 'label' => 'Article Published', 'help' => 'Total number of articles published. e.g., 12K'], ['key' => 'registered_users', 'label' => 'Registered Users', 'help' => 'Total number of registered users. e.g., 12K'], ['key' => 'letter_subscribers', 'label' => 'Letter Subscribers', 'help' => 'Total number of newsletter subscribers. e.g., 12K'], ['key' => 'founded_in', 'label' => 'Founded In', 'help' => 'The year your site was founded, e.g. 2024.']] as $stat)
                                <div class="mb-3">
                                    <label class="form-label" for="about-{{ $stat['key'] }}">{{ $stat['label'] }}</label>
                                    <div id="editor-about-{{ $stat['key'] }}">
                                        <textarea class="form-control editor" name="{{ $stat['key'] }}" id="about-{{ $stat['key'] }}"
                                            aria-describedby="help-about-{{ $stat['key'] }}">{{ old($stat['key'], $cms[$stat['key']] ?? '') }}</textarea>
                                    </div>
                                    @include('backoffice._components.field-error', ['field' => $stat['key']])
                                    <div id="help-about-{{ $stat['key'] }}" class="form-text">{{ $stat['help'] }}</div>
                                </div>
                            @endforeach

                            <button class="btn btn-primary">Save Statistics</button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed text-primary" type="button" data-bs-toggle="collapse"
                        data-bs-target="#panel-story" aria-expanded="false" aria-controls="panel-story">
                        Our Story
                    </button>
                </h2>
                <div id="panel-story" class="accordion-collapse collapse">
                    <div class="accordion-body">
                        <form method="POST">
                            @csrf

                            <div class="mb-3">
                                <label class="form-label" for="story_title">Title</label>
                                <div id="editor-story_title">
                                    <textarea class="form-control editor" name="story_title" id="story_title" aria-describedby="help-story-title">{{ old('story_title', $cms['story_title'] ?? '') }}</textarea>
                                </div>
                                @include('backoffice._components.field-error', ['field' => 'story_title'])
                                <div id="help-story-title" class="form-text">
                                    Small label shown above the story heading.
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label" for="story_heading">Heading</label>
                                <div id="editor-story_heading">
                                    <textarea class="form-control editor" name="story_heading" id="story_heading" aria-describedby="help-story-heading">{{ old('story_heading', $cms['story_heading'] ?? '') }}</textarea>
                                </div>
                                @include('backoffice._components.field-error', ['field' => 'story_heading'])
                                <div id="help-story-heading" class="form-text">
                                    Heading for the Our Story section.
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label" for="about-story-paragraph-1">First Paragraph</label>
                                <div id="editor-about-story-paragraph-1">
                                    <textarea class="form-control editor" name="story_paragraph_1" id="about-story-paragraph-1"
                                        aria-describedby="help-about-story-paragraph-1">{{ old('story_paragraph_1', $cms['story_paragraph_1'] ?? '') }}</textarea>
                                </div>
                                @include('backoffice._components.field-error', ['field' => 'story_paragraph_1'])
                                <div id="help-about-story-paragraph-1" class="form-text">
                                    First paragraph of the story.
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label" for="about-story-paragraph-2">Second Paragraph</label>
                                <div id="editor-about-story-paragraph-2">
                                    <textarea class="form-control editor" name="story_paragraph_2" id="about-story-paragraph-2"
                                        aria-describedby="help-about-story-paragraph-2">{{ old('story_paragraph_2', $cms['story_paragraph_2'] ?? '') }}</textarea>
                                </div>
                                @include('backoffice._components.field-error', ['field' => 'story_paragraph_2'])
                                <div id="help-about-story-paragraph-2" class="form-text">
                                    Second paragraph of the story.
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Milestones</label>
                                <div class="mb-2 form-text">Fill in up to 5 milestones. Leave a row blank to skip it.</div>
                                @for ($i = 1; $i <= 5; $i++)
                                    <div class="p-3 mb-2 border rounded">
                                        <div class="mb-2 text-muted small">Milestone {{ $i }}</div>
                                        <div class="row g-2">
                                            <div class="col-md-2">
                                                <input type="text" class="form-control @error("milestone{$i}_year") is-invalid @enderror"
                                                    name="milestone{{ $i }}_year"
                                                    value="{{ old("milestone{$i}_year", $cms["milestone{$i}_year"] ?? '') }}"
                                                    placeholder="Year" />
                                                @include('backoffice._components.field-error', ['field' => "milestone{$i}_year"])
                                            </div>
                                            <div class="col-md-4">
                                                <input type="text" class="form-control @error("milestone{$i}_title") is-invalid @enderror"
                                                    name="milestone{{ $i }}_title"
                                                    value="{{ old("milestone{$i}_title", $cms["milestone{$i}_title"] ?? '') }}"
                                                    placeholder="Title" />
                                                @include('backoffice._components.field-error', ['field' => "milestone{$i}_title"])
                                            </div>
                                            <div class="col-md-6">
                                                <input type="text" class="form-control @error("milestone{$i}_text") is-invalid @enderror"
                                                    name="milestone{{ $i }}_text"
                                                    value="{{ old("milestone{$i}_text", $cms["milestone{$i}_text"] ?? '') }}"
                                                    placeholder="Description" />
                                                @include('backoffice._components.field-error', ['field' => "milestone{$i}_text"])
                                            </div>
                                        </div>
                                    </div>
                                @endfor
                            </div>

                            <button class="mt-3 btn btn-primary">Save Our Story</button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed text-primary" type="button" data-bs-toggle="collapse"
                        data-bs-target="#panel-values" aria-expanded="false" aria-controls="panel-values">
                        What We Stand For
                    </button>
                </h2>
                <div id="panel-values" class="accordion-collapse collapse">
                    <div class="accordion-body">
                        <form method="POST">
                            @csrf

                            <div class="mb-3">
                                <label class="form-label" for="values_title">Title</label>
                                <div id="editor-values_title">
                                    <textarea class="form-control editor" name="values_title" id="values_title" aria-describedby="help-values-title">{{ old('values_title', $cms['values_title'] ?? '') }}</textarea>
                                </div>
                                @include('backoffice._components.field-error', ['field' => 'values_title'])
                                <div id="help-values-title" class="form-text">
                                    Small label shown above the values heading.
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label" for="values_heading">Heading</label>
                                <div id="editor-values_heading">
                                    <textarea class="form-control editor" name="values_heading" id="values_heading"
                                        aria-describedby="help-values-heading">{{ old('values_heading', $cms['values_heading'] ?? '') }}</textarea>
                                </div>
                                @include('backoffice._components.field-error', ['field' => 'values_heading'])
                                <div id="help-values-heading" class="form-text">
                                    Heading for the values section.
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Value Cards</label>
                                <div class="mb-2 form-text">Fill in up to 4 value cards. Leave a row blank to skip it.
                                </div>
                                @for ($i = 1; $i <= 4; $i++)
                                    <div class="p-3 mb-2 border rounded">
                                        <div class="mb-2 text-muted small">Value Card {{ $i }}</div>
                                        <div class="row g-2">
                                            <div class="col-md-3">
                                                @include('backoffice.cms.icon-options', [
                                                    'name' => "value{$i}_icon",
                                                    'selected' => old(
                                                        "value{$i}_icon",
                                                        $cms["value{$i}_icon"] ?? ''),
                                                ])
                                                @include('backoffice._components.field-error', ['field' => "value{$i}_icon"])
                                            </div>
                                            <div class="col-md-4">
                                                <input type="text" class="form-control @error("value{$i}_title") is-invalid @enderror"
                                                    name="value{{ $i }}_title"
                                                    value="{{ old("value{$i}_title", $cms["value{$i}_title"] ?? '') }}"
                                                    placeholder="Title" />
                                                @include('backoffice._components.field-error', ['field' => "value{$i}_title"])
                                            </div>
                                            <div class="col-md-5">
                                                <input type="text" class="form-control @error("value{$i}_text") is-invalid @enderror"
                                                    name="value{{ $i }}_text"
                                                    value="{{ old("value{$i}_text", $cms["value{$i}_text"] ?? '') }}"
                                                    placeholder="Description" />
                                                @include('backoffice._components.field-error', ['field' => "value{$i}_text"])
                                            </div>
                                        </div>
                                    </div>
                                @endfor
                            </div>

                            <button class="mt-3 btn btn-primary">Save Values</button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed text-primary" type="button" data-bs-toggle="collapse"
                        data-bs-target="#panel-cta" aria-expanded="false" aria-controls="panel-cta">
                        Write For Us
                    </button>
                </h2>
                <div id="panel-cta" class="accordion-collapse collapse">
                    <div class="accordion-body">
                        <form method="POST">
                            @csrf

                            <div class="mb-3">
                                <label class="form-label" for="cta_title">Title</label>
                                <div id="editor-cta_title">
                                    <textarea class="form-control editor" name="cta_title" id="cta_title" aria-describedby="help-cta-title">{{ old('cta_title', $cms['cta_title'] ?? '') }}</textarea>
                                </div>
                                @include('backoffice._components.field-error', ['field' => 'cta_title'])
                                <div id="help-cta-title" class="form-text">
                                    Small label shown above the CTA heading.
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label" for="cta_heading">Heading</label>
                                <div id="editor-cta_heading">
                                    <textarea class="form-control editor" name="cta_heading" id="cta_heading" aria-describedby="help-cta-heading">{{ old('cta_heading', $cms['cta_heading'] ?? '') }}</textarea>
                                </div>
                                @include('backoffice._components.field-error', ['field' => 'cta_heading'])
                                <div id="help-cta-heading" class="form-text">
                                    Heading for the Write For Us block.
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label" for="about-cta-description">Description</label>
                                <div id="editor-about-cta-description">
                                    <textarea class="form-control editor" name="cta_description" id="about-cta-description"
                                        aria-describedby="help-about-cta-description">{{ old('cta_description', $cms['cta_description'] ?? '') }}</textarea>
                                </div>
                                @include('backoffice._components.field-error', ['field' => 'cta_description'])
                                <div id="help-about-cta-description" class="form-text">
                                    Supporting paragraph shown under the CTA heading.
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-sm-6 mb-3">
                                    <label class="form-label" for="about-cta-button-text">Button Text</label>
                                    <input type="text" class="form-control @error('cta_button_text') is-invalid @enderror" name="cta_button_text"
                                        id="about-cta-button-text" aria-describedby="help-about-cta-button-text"
                                        value="{{ old('cta_button_text', $cms['cta_button_text'] ?? '') }}" />
                                    @include('backoffice._components.field-error', ['field' => 'cta_button_text'])
                                    <div id="help-about-cta-button-text" class="form-text">Label for the CTA button.</div>
                                </div>
                            </div>

                            <button class="btn btn-primary">Save Write For Us</button>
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
