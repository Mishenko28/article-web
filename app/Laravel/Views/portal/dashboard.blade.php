@extends('portal._layouts.main')

@section('page-content')
    <div class="container-lg">
        @include('portal._components.page-guide', [
            'guide_title' => 'Welcome back, ' . $user->first_name,
            'guide_text' =>
                'Use this portal to manage your account and the articles you write for the public website.',
            'guide_link' => route('web.home'),
            'guide_link_label' => 'View public site',
        ])

        <div class="row g-3 mb-3">
            <div class="col-6">
                <div class="card">
                    <div class="card-body">
                        <p class="mb-1 text-muted small">My articles</p>
                        <p class="mb-0 fs-4 fw-bold">{{ $total_articles }}</p>
                    </div>
                </div>
            </div>
            <div class="col-6">
                <div class="card">
                    <div class="card-body">
                        <p class="mb-1 text-muted small">Total views</p>
                        <p class="mb-0 fs-4 fw-bold text-primary">{{ number_format($total_views) }}</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-body">
                <div class="d-flex gap-2 mb-2 align-items-center">
                    <i class="fs-4 text-primary bi bi-journal-text" aria-hidden="true"></i>
                    <h2 class="mb-0 h6">Your Articles</h2>
                </div>
                <p class="text-muted small">Write a new story or continue working on an existing one.</p>
                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('portal.articles.create') }}" class="btn btn-sm btn-primary">
                        <i class="bi bi-plus-lg"></i>
                        New Article
                    </a>
                    <a href="{{ route('portal.articles.index') }}" class="btn btn-sm btn-outline-primary">
                        <i class="bi bi-list-ul"></i>
                        View My Articles
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection
