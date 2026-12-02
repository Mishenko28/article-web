@extends('backoffice._layouts.main')

@section('page-content')
    @php
        $cms = $variables->pluck('content', 'section')->all();
    @endphp

    <div class="container-lg">
        @include('backoffice._components.page-guide', [
            'guide_title' => 'Editing the Articles page',
            'guide_text' =>
                'This content appears on the public Articles page. Article cards and article lists are not editable here. Leave a field empty to use the built-in default.',
            'guide_link' => route('web.articles'),
            'guide_link_label' => 'View public site',
        ])

        <div class="accordion">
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
                                @include('backoffice._components.field-error', ['field' => 'newsletter_title'])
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
                                @include('backoffice._components.field-error', ['field' => 'newsletter_heading'])
                                <div id="help-newsletter-heading" class="form-text">
                                    Heading for the newsletter block.
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label" for="articles-newsletter-description">Description</label>
                                <div id="editor-articles-newsletter-description">
                                    <textarea class="form-control editor" name="newsletter_description" id="articles-newsletter-description"
                                        aria-describedby="help-articles-newsletter-description">{{ old('newsletter_description', $cms['newsletter_description'] ?? '') }}</textarea>
                                </div>
                                @include('backoffice._components.field-error', ['field' => 'newsletter_description'])
                                <div id="help-articles-newsletter-description" class="form-text">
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
