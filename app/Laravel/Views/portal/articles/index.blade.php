@extends('portal._layouts.main')

@section('page-content')
    <div class="container-lg">
        @include('portal._components.page-guide', [
            'guide_title' => 'My articles',
            'guide_text' =>
                'Write and manage your stories. Active articles appear on the public Articles page. Inactive articles are not shown on the public site.',
            'guide_link' => route('web.articles'),
            'guide_link_label' => 'View public Articles page',
        ])

        <div class="row g-3 mb-3">
            <div class="col-6">
                <div class="card">
                    <div class="card-body">
                        <p class="mb-1 text-muted small">Total articles</p>
                        <p class="mb-0 fs-4 fw-bold">{{ $total_count }}</p>
                    </div>
                </div>
            </div>
            <div class="col-6">
                <div class="card">
                    <div class="card-body">
                        <p class="mb-1 text-muted small">Inactive</p>
                        <p class="mb-0 fs-4 fw-bold">{{ $total_inactive }}</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="d-flex flex-wrap gap-2 card-header justify-content-between align-items-center">
                <div>
                    <p class="mb-0 fw-medium">Your articles</p>
                    <small class="text-muted">Inactive articles are hidden from the public site.</small>
                </div>
                <a href="{{ route('portal.articles.create') }}" class="btn btn-sm btn-primary">
                    <i class="bi bi-plus-lg"></i>
                    New Article
                </a>
            </div>
            <div class="card-body">


                <div class="table-responsive">
                    <table class="table align-middle">
                        <thead>
                            <tr>
                                <th scope="col">Article</th>
                                <th scope="col">Category</th>
                                <th scope="col">Status</th>
                                <th scope="col">Created</th>
                                <th scope="col">Views</th>
                                <th scope="col">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($records as $record)
                                <tr>
                                    <td>
                                        <div class="d-flex gap-2 align-items-center">
                                            <div>
                                                <p class="mb-0 fw-medium">{{ $record->name }}</p>
                                                @if ($record->read_time)
                                                    <small class="text-muted">{{ $record->read_time . ' min read' }}</small>
                                                @endif
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge text-bg-light">{{ strtoupper($record->category) }}</span>
                                    </td>
                                    <td>
                                        @if ($record->is_active)
                                            <span class="badge text-bg-success">Active</span>
                                        @else
                                            <span class="badge text-bg-warning">Inactive</span>
                                        @endif

                                        @if ($record->is_featured)
                                            <span class="badge text-bg-primary">Featured</span>
                                        @endif
                                    </td>
                                    <td>{{ $record->created_at->format('F j, Y') }}</td>
                                    <td>{{ number_format($record->views) }}</td>
                                    <td>
                                        <div class="d-flex gap-1">
                                            <a href="{{ route('portal.articles.edit', $record->id) }}"
                                                class="btn btn-sm btn-primary">Edit</a>

                                            @if ($record->is_active)
                                                <a href="{{ route('web.article', $record) }}"
                                                    class="btn btn-sm btn-info">View</a>
                                            @endif

                                            <form method="POST" class="confirm-form">
                                                @csrf
                                                @method('DELETE')
                                                <input type="hidden" name="id" value="{{ $record->id }}">
                                                <button type="submit" class="btn btn-sm btn-danger">
                                                    Delete
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="py-4 text-center">
                                        <i class="d-block mb-2 fs-4 text-muted bi bi-journal-text" aria-hidden="true"></i>
                                        <span class="d-block fw-medium">No articles yet.</span>
                                        <small class="text-muted">Start writing your first story.</small>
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
