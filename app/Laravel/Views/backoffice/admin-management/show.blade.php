@extends('backoffice._layouts.main')

@section('page-content')
    <div class="container-lg">
        @include('backoffice._components.page-guide', [
            'guide_title' => 'Admin account details',
            'guide_text' => 'This admin can sign in to the Admin Portal and manage every account.',
        ])

        <a class="mb-3 btn btn-secondary" href="{{ route('backoffice.admin-management.index') }}">
            <i class="bi bi-arrow-90deg-left"></i>
            Go back
        </a>
        <div class="card">
            <div class="card-header">
                Admin Account Details
            </div>
            <div class="card-body">
                <div class="d-flex flex-column flex-md-row gap-md-5 mb-3">
                    <div class="mb-3">
                        <label class="text-muted">Profile Photo</label>
                        <img src="{{ $record->avatar_path ? asset('storage/' . $record->avatar_path) : asset('assets/images/default_avatar.jpg') }}"
                            alt="{{ $record->full_name }}"
                            class="d-block border rounded-circle border-dark-subtle object-fit-cover img-fluid avatar-image-sm">
                    </div>
                    <div class="row">
                        <div class="col-12 mb-3">
                            <label class="text-muted">Full Name</label>
                            <p class="card-text fw-medium">{{ $record->full_name }}</p>
                        </div>
                        <div class="col-12 mb-3">
                            <label class="text-muted">Email</label>
                            <p class="card-text fw-medium">{{ $record->email }}</p>
                        </div>
                    </div>
                </div>
                <div class="d-flex gap-1 mb-3">
                    <a href="{{ route('backoffice.admin-management.edit', $record->id) }}" class="btn btn-primary">
                        <i class="bi bi-pencil-square"></i>
                        Edit
                    </a>

                    <form method="POST" class="confirm-form">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">
                            Delete
                        </button>
                    </form>
                </div>
            </div>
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
