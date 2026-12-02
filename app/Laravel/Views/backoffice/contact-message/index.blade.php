@extends('backoffice._layouts.main')

@section('page-content')
    <div class="container-lg">
        @include('backoffice._components.page-guide', [
            'guide_title' => 'Managing contact messages',
            'guide_text' => 'Review and manage messages submitted through the contact form on the website.',
        ])

        <div class="card">
            <div class="card-header">
                <p class="mb-0 fw-medium">List of Contact Messages</p>
                <small class="text-muted">Click on a message to view full details.</small>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th scope="col">Name</th>
                                <th scope="col">Email</th>
                                <th scope="col">Subject</th>
                                <th scope="col">Message Preview</th>
                                <th scope="col" class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($records as $index => $record)
                                <tr>
                                    <td scope="row">{{ $record->name }}</td>
                                    <td scope="row">{{ $record->email }}</td>
                                    <td scope="row">{{ $record->subject }}</td>
                                    <td scope="row">
                                        {{ str($record->message)->limit(50) }}
                                    </td>
                                    <td class="text-end">
                                        <a href="{{ route('backoffice.contacts.show', $record) }}"
                                            class="btn btn-sm btn-outline-primary">
                                            <i class="bi bi-eye"></i> View
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="py-4 text-center">
                                        <i class="d-block mb-2 fs-4 text-muted bi bi-envelope" aria-hidden="true"></i>
                                        <span class="d-block fw-medium">No contact messages yet.</span>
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
