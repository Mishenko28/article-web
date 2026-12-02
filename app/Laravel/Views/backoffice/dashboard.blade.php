@extends('backoffice._layouts.main')

@section('page-content')
    <div class="container-lg">
        @include('backoffice._components.page-guide', [
            'guide_title' => 'Welcome to the Admin Portal',
            'guide_text' => 'This area manages the public website content and the people who use the platform.',
        ])

        <div class="mb-3 card">
            <div class="card-body">
                <div class="d-flex gap-2 mb-2 align-items-center">
                    <i class="fs-4 text-primary bi bi-window-stack" aria-hidden="true"></i>
                    <h2 class="mb-0 h6">Website Content</h2>
                </div>
                <p class="text-muted small">Edit the content shown on the public pages of the website.</p>
                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('backoffice.cms.home.index') }}" class="btn btn-sm btn-primary">
                        <i class="bi bi-house"></i>
                        Home
                    </a>
                    <a href="{{ route('backoffice.cms.about.index') }}" class="btn btn-sm btn-primary">
                        <i class="bi bi-file-earmark-person"></i>
                        About
                    </a>
                    <a href="{{ route('backoffice.cms.contact.index') }}" class="btn btn-sm btn-primary">
                        <i class="bi bi-telephone"></i>
                        Contact
                    </a>
                    <a href="{{ route('backoffice.cms.articles.index') }}" class="btn btn-sm btn-primary">
                        <i class="bi bi-card-text"></i>
                        Articles
                    </a>
                </div>
            </div>
        </div>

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

        <div class="row g-3">
            <div class="col-md-6 col-xl-3">
                <div class="card h-100">
                    <div class="d-flex flex-column card-body">
                        <div class="d-flex gap-2 mb-2 align-items-center">
                            <i class="fs-4 text-primary bi bi-people" aria-hidden="true"></i>
                            <h2 class="mb-0 h6">User Accounts</h2>
                        </div>
                        <p class="flex-grow-1 text-muted small">
                            Users who sign in to the User Portal to manage their account.</p>
                        <a href="{{ route('backoffice.user-management.index') }}"
                            class="btn btn-sm btn-primary align-self-start">Manage users</a>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-xl-3">
                <div class="card h-100">
                    <div class="d-flex flex-column card-body">
                        <div class="d-flex gap-2 mb-2 align-items-center">
                            <i class="fs-4 text-primary bi bi-person-gear" aria-hidden="true"></i>
                            <h2 class="mb-0 h6">Admin Accounts</h2>
                        </div>
                        <p class="flex-grow-1 text-muted small">
                            Admins who can sign in to this Admin Portal and manage every account.</p>
                        <a href="{{ route('backoffice.admin-management.index') }}"
                            class="btn btn-sm btn-primary align-self-start">Manage admins</a>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-xl-3">
                <div class="card h-100">
                    <div class="d-flex flex-column card-body">
                        <div class="d-flex gap-2 mb-2 align-items-center">
                            <i class="fs-4 text-primary bi bi-person-square" aria-hidden="true"></i>
                            <h2 class="mb-0 h6">My Profile</h2>
                        </div>
                        <p class="flex-grow-1 text-muted small">Update your own name, photo, email, and password.</p>
                        <a href="{{ route('backoffice.profile.index') }}"
                            class="btn btn-sm btn-primary align-self-start">Edit profile</a>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-xl-3">
                <div class="card h-100">
                    <div class="d-flex flex-column card-body">
                        <div class="d-flex gap-2 mb-2 align-items-center">
                            <i class="fs-4 text-primary bi bi-file-earmark" aria-hidden="true"></i>
                            <h2 class="mb-0 h6">Article List</h2>
                        </div>
                        <p class="flex-grow-1 text-muted small">Manage articles and view their status.</p>
                        <a href="{{ route('backoffice.articles.index') }}"
                            class="btn btn-sm btn-primary align-self-start">View articles</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
