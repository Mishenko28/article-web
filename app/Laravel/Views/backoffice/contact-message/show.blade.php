@extends('backoffice._layouts.main')

@section('page-content')
    <div class="container-lg">
        @include('backoffice._components.page-guide', [
            'guide_title' => 'Contact message details',
            'guide_text' => 'Review the details of this contact message submitted through the website.',
        ])

        <a class="mb-3 btn btn-secondary" href="{{ route('backoffice.contacts.index') }}">
            <i class="bi bi-arrow-90deg-left"></i>
            Go back
        </a>
        <div class="card">
            <div class="card-header">
                Contact Message Details
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-6 mb-3">
                        <label class="text-muted">Name</label>
                        <p class="card-text fw-medium">{{ $record->name }}</p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="text-muted">Email</label>
                        <p class="card-text fw-medium">{{ $record->email }}</p>
                    </div>
                    <div class="col-12 mb-3">
                        <label class="text-muted">Subject</label>
                        <p class="card-text fw-medium">{{ $record->subject }}</p>
                    </div>
                    <div class="col-12 mb-3">
                        <label class="text-muted">Message</label>
                        <p class="p-3 card-text border rounded lead">
                            {{ nl2br(e($record->message)) }}
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
