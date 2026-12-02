@extends('backoffice._layouts.main')

@section('page-content')
    <div class="container-lg">
        @include('backoffice._components.page-guide', [
            'guide_title' => 'Managing users',
            'guide_text' =>
                'Users sign in to the User Portal to manage their account. You can create, view, edit, or delete their accounts here.',
        ])

        <div class="card">
            <div class="d-flex gap-2 card-header justify-content-between align-items-center">
                <div>
                    <p class="mb-0 fw-medium">List of User Accounts</p>
                    <small class="text-muted">Accounts that can sign in to the User Portal.</small>
                </div>
                <a href="{{ route('backoffice.user-management.create') }}" class="btn btn-sm btn-primary">
                    <i class="bi bi-person-plus"></i>
                    Add User
                </a>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th scope="col">First Name</th>
                                <th scope="col">Last Name</th>
                                <th scope="col">Email</th>
                                <th scope="col">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($records as $index => $record)
                                <tr>
                                    <td scope="row">{{ $record->first_name }}</td>
                                    <td scope="row">{{ $record->last_name }}</td>
                                    <td scope="row">{{ $record->email }}</td>
                                    <td scope="row">
                                        <div class="d-flex gap-1">
                                            <a href="{{ route('backoffice.user-management.edit', $record->id) }}"
                                                class="col btn btn-sm btn-primary actions">Edit</a>

                                            <a href="{{ route('backoffice.user-management.show', $record->id) }}"
                                                class="col btn btn-sm btn-info actions">View</a>

                                            <form method="POST" class="w-100 confirm-form actions">
                                                @csrf
                                                @method('DELETE')
                                                <input type="hidden" name="id" value="{{ $record->id }}">
                                                <button type="submit" class="btn btn-sm btn-danger w-100">
                                                    Delete
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="py-4 text-center">
                                        <i class="d-block mb-2 fs-4 text-muted bi bi-people" aria-hidden="true"></i>
                                        <span class="d-block fw-medium">No user accounts yet.</span>
                                        <small class="text-muted">Create one to get started.</small>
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
        .actions {
            max-width: 70px;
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
