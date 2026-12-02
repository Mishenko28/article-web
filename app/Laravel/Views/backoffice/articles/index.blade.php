@extends('backoffice._layouts.main')

@section('page-content')
    <div class="container-lg">
        @include('backoffice._components.page-guide', [
            'guide_title' => 'Managing articles',
            'guide_text' =>
                'This list shows every article written in the User Portal. Use Active/Inactive to control whether an article can appear publicly, and Feature to choose the story shown in the Featured section.',
            'guide_link' => route('web.articles'),
            'guide_link_label' => 'View public Articles page',
        ])

        <div class="row g-3 mb-3">
            <div class="col-6 col-lg-4">
                <div class="card">
                    <div class="card-body">
                        <p class="mb-1 text-muted small">Total</p>
                        <p class="mb-0 fs-4 fw-bold">{{ $article_total }}</p>
                    </div>
                </div>
            </div>
            <div class="col-6 col-lg-4">
                <div class="card">
                    <div class="card-body">
                        <p class="mb-1 text-muted small">Active</p>
                        <p class="mb-0 fs-4 fw-bold">{{ $article_active_total }}</p>
                    </div>
                </div>
            </div>
            <div class="col-6 col-lg-4">
                <div class="card">
                    <div class="card-body">
                        <p class="mb-1 text-muted small">Inactive</p>
                        <p class="mb-0 fs-4 fw-bold">{{ $article_inactive_total }}</p>
                    </div>
                </div>
            </div>
        </div>

        @if ($currentFeatured)
            <div
                class="d-flex flex-wrap gap-2 mb-3 alert alert-primary border-0 justify-content-between align-items-center">
                <div class="d-flex gap-2 align-items-center">
                    <i class="fs-5 bi bi-star-fill" aria-hidden="true"></i>
                    <div>
                        <p class="mb-0 fw-semibold">Featured: {{ $currentFeatured->name }}</p>
                        <small>By
                            {{ trim($currentFeatured->user?->first_name . ' ' . $currentFeatured->user?->last_name) }}
                            ·
                            {{ strtoupper($currentFeatured->category) }}</small>
                    </div>
                </div>
                <div class="d-flex flex-wrap gap-2">
                    @if ($currentFeatured->is_active)
                        <a href="{{ route('web.article', $currentFeatured) }}"
                            class="btn btn-sm btn-outline-primary">View</a>
                    @endif
                    <form method="POST" class="confirm-form">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-outline-danger">Clear featured</button>
                    </form>
                </div>
            </div>
        @else
            <div class="mb-3 alert alert-secondary border-0">
                No featured article selected.
            </div>
        @endif

        <div class="card">
            <div class="card-header">
                <p class="mb-0 fw-medium">All Articles</p>
                <small class="text-muted">
                    Author drafts are hidden publicly until the author publishes them. Inactive articles are hidden by an
                    admin.
                </small>
            </div>
            <div class="card-body">
                <form method="GET" class="row g-2 mb-3">
                    <div class="col-lg-4">
                        <input type="search" class="form-control" id="filter-search" name="search"
                            value="{{ $filters['search'] }}" placeholder="Search title, content, or author…">
                    </div>
                    <div class="col-6 col-lg-2">
                        <select class="form-select" name="category" id="filter-category">
                            <option value="">All categories</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->value }}" @selected($filters['category'] === $category->value)>
                                    {{ $category->value }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-6 col-lg-2">
                        <select class="form-select" name="active" id="filter-active">
                            <option value="">Any visibility</option>
                            <option value="1" @selected($filters['active'] === '1')>Active</option>
                            <option value="0" @selected($filters['active'] === '0')>Inactive</option>
                        </select>
                    </div>
                    <div class="col-lg-4 d-flex flex-wrap gap-2">
                        <button class="btn btn-primary" type="submit">Apply filters</button>
                        <a class="btn btn-outline-secondary" href="{{ route('backoffice.articles.index') }}">Reset</a>
                    </div>
                </form>

                <div class="table-responsive">
                    <table class="table align-middle">
                        <thead>
                            <tr>
                                <th scope="col">Article</th>
                                <th scope="col">Category</th>
                                <th scope="col">Visibility</th>
                                <th scope="col">Featured</th>
                                <th scope="col">Published</th>
                                <th scope="col">Views</th>
                                <th scope="col">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($records as $record)
                                <tr class="{{ $record->is_featured ? 'table-active' : '' }}">
                                    <td>
                                        <div class="d-flex gap-2 align-items-center">
                                            <div>
                                                <p class="mb-0 fw-medium">{{ $record->name }}</p>
                                                <small class="text-muted">
                                                    By
                                                    {{ trim($record->user?->first_name . ' ' . $record->user?->last_name) }}
                                                </small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge text-bg-light">{{ strtoupper($record->category) }}</span>
                                    </td>
                                    <td>
                                        <form method="POST" class="confirm-form">
                                            @csrf
                                            <input type="hidden" name="id" value="{{ $record->id }}">
                                            <button type="submit"
                                                class="btn btn-sm {{ $record->is_active ? 'btn-success' : 'btn-outline-secondary' }}">
                                                {{ $record->is_active ? 'Active' : 'Inactive' }}
                                            </button>
                                        </form>
                                    </td>
                                    <td>
                                        @if ($record->is_featured)
                                            <form method="POST" class="confirm-form">
                                                @csrf
                                                @method('DELETE')
                                                <input type="hidden" name="id" value="{{ $record->id }}">
                                                <button type="submit" class="btn btn-sm btn-primary">
                                                    Featured
                                                </button>
                                            </form>
                                        @elseif ($record->is_active)
                                            <form method="POST" class="confirm-form">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="id" value="{{ $record->id }}">
                                                <button type="submit" class="btn btn-sm btn-outline-primary">
                                                    Feature
                                                </button>
                                            </form>
                                        @else
                                            <button type="button" class="btn btn-sm btn-outline-secondary" disabled>
                                                Feature
                                            </button>
                                        @endif
                                    </td>
                                    <td>{{ $record->created_at->format('F j, Y') }}</td>
                                    <td>{{ number_format($record->views) }}</td>
                                    <td>
                                        @if ($record->is_active)
                                            <a href="{{ route('web.article', $record) }}"
                                                class="btn btn-sm btn-info">View</a>
                                        @else
                                            <span class="text-muted small">Hidden</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="py-4 text-center">
                                        <i class="d-block mb-2 fs-4 text-muted bi bi-collection" aria-hidden="true"></i>
                                        <span class="d-block fw-medium">No articles found.</span>
                                        <small class="text-muted">Try changing the filters, or wait for authors to write
                                            articles in the User Portal.</small>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            @if ($records->hasPages())
                <div class="card-footer">
                    {{ $records->links() }}
                </div>
            @endif
        </div>
    </div>
@endsection

@section('page-styles')
    <style>
        .article-thumb {
            width: 64px;
            height: 48px;
        }
    </style>
@endsection

@section('page-scripts')
    <script>
        document.querySelectorAll('.confirm-form').forEach(function(form) {
            form.addEventListener('submit', function(event) {
                event.preventDefault();

                Swal.fire({
                    title: form.dataset.confirmTitle || 'Are you sure?',
                    text: form.dataset.confirmText || '',
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Yes, continue'
                }).then(function(result) {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            });
        });
    </script>
@endsection
