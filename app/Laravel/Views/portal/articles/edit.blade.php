@extends('portal._layouts.main')

@section('page-content')
    <div class="container-lg">
        @include('portal._components.page-guide', [
            'guide_title' => 'Editing your article',
            'guide_text' => 'Update the story and save your changes.',
        ])

        <a class="mb-3 btn btn-secondary" href="{{ route('portal.articles.index') }}">
            <i class="bi bi-arrow-90deg-left"></i>
            Go back
        </a>

        <div class="card">
            <div class="card-header">
                Edit Article
            </div>
            <div class="card-body">
                <form method="POST" enctype="multipart/form-data" class="form article-form">
                    @csrf

                    <div class="row g-3">
                        <div class="col-lg-8">
                            <div class="mb-3">
                                <label for="article-title" class="form-label">
                                    Title
                                    <span>*</span>
                                </label>
                                <input required type="text" class="form-control @error('name') is-invalid @enderror"
                                    name="name" id="article-title" value="{{ old('name', $article->name) }}" />
                                @include('portal._components.field-error', ['field' => 'name'])
                            </div>

                            <div class="mb-3">
                                <label for="article-summary" class="form-label">Summary</label>
                                <input type="text" class="form-control @error('description') is-invalid @enderror"
                                    name="description" id="article-summary"
                                    value="{{ old('description', $article->description) }}" />
                                @include('portal._components.field-error', ['field' => 'description'])
                            </div>

                            <div class="mb-3">
                                <label for="article-content" class="form-label">
                                    Content
                                    <span>*</span>
                                </label>
                                <textarea class="form-control editor @error('content') is-invalid @enderror" name="content" id="article-content"
                                    rows="16">
                                    {{ old('content', $article->content) }}
                                </textarea>
                                @include('portal._components.field-error', ['field' => 'content'])
                            </div>
                        </div>

                        <div class="col-lg-4">
                            <div class="mb-3 card">
                                <div class="card-header">Details</div>
                                <div class="card-body">
                                    <div class="mb-3">
                                        <label for="article-category" class="form-label">
                                            Category
                                            <span>*</span>
                                        </label>
                                        <select class="form-select @error('category') is-invalid @enderror" name="category"
                                            id="article-category">
                                            <option value="">Choose a category</option>
                                            @foreach ($categories as $category)
                                                <option value="{{ $category->value }}" @selected(old('category', $article->category) === $category->value)>
                                                    {{ $category->value }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @include('portal._components.field-error', ['field' => 'category'])
                                    </div>

                                    <div class="mb-3">
                                        <label for="article-read-time" class="form-label">Read time (minutes)</label>
                                        <input type="number" class="form-control @error('read_time') is-invalid @enderror"
                                            name="read_time" id="article-read-time" min="1" max="120"
                                            value="{{ old('read_time', $article->read_time) }}" />
                                        @include('portal._components.field-error', [
                                            'field' => 'read_time',
                                        ])
                                        <div class="form-text">Leave blank to calculate automatically.</div>
                                    </div>
                                </div>
                            </div>

                            <div class="mb-3 card">
                                <div class="card-header">Cover image</div>
                                <div class="card-body">
                                    @if ($article->cover_image)
                                        <img id="cover-preview" src="{{ asset('storage/' . $article->cover_image) }}"
                                            alt="Cover preview" class="mb-2 rounded w-100 cover-preview">
                                    @else
                                        <img id="cover-preview" src="" alt="Cover preview"
                                            class="d-none mb-2 rounded w-100 cover-preview">
                                    @endif
                                    <input type="file" class="form-control @error('cover_image') is-invalid @enderror"
                                        name="cover_image" id="article-cover" accept="image/*" />
                                    @include('portal._components.field-error', ['field' => 'cover_image'])
                                    <div class="form-text">JPEG, PNG, or WebP. Maximum 5MB.</div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div>
                        <button type="submit" class="btn btn-primary">Update Article</button>
                        <a href="{{ route('portal.articles.index') }}" class="btn btn-outline-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@section('page-scripts')
    @include('portal.articles.editor-scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const coverInput = document.getElementById('article-cover');
            const coverPreview = document.getElementById('cover-preview');
            let objectUrl = null;

            if (coverInput && coverPreview) {
                coverInput.addEventListener('change', function() {
                    const file = this.files[0];

                    if (!file) {
                        return;
                    }

                    if (objectUrl) {
                        URL.revokeObjectURL(objectUrl);
                    }

                    objectUrl = URL.createObjectURL(file);
                    coverPreview.src = objectUrl;
                    coverPreview.classList.remove('d-none');
                });
            }

            const form = document.querySelector('.article-form');

            if (form) {
                form.addEventListener('submit', function(event) {
                    event.preventDefault();

                    Swal.fire({
                        title: 'Update this article?',
                        text: 'Your changes will be saved to your article list.',
                        icon: 'question',
                        showCancelButton: true,
                        confirmButtonColor: '#3085d6',
                        cancelButtonColor: '#6c757d',
                        confirmButtonText: 'Yes, update it'
                    }).then(function(result) {
                        if (result.isConfirmed) {
                            Object.values(window.articleEditors || {}).forEach(function(editor) {
                                editor.updateSourceElement();
                            });
                            form.submit();
                        }
                    });
                });
            }
        });
    </script>
@endsection
