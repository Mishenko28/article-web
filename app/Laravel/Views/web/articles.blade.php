@extends('web._layouts.main')

@section('page-content')
    @php
        $defaults = [
            'newsletter_title' => 'The weekly letter',
            'newsletter_heading' => 'Never miss a good story.',
            'newsletter_description' =>
                'Join thousands of readers who get our best articles, a short editor note, and one recommended read every Friday.',
        ];
        $cms = cms_merge($defaults, $variables);
    @endphp

    {{-- page title --}}
    <section class="container py-5 text-center intro-section">
        <p class="mt-5 text-primary fw-medium text-uppercase intro-title h6">The journal</p>
        <h1 class="m-auto lh-1 text-center fw-bold font-title subtitle display-3">{{ $title_page }}</h1>
        <p class="py-3 m-auto text-muted subtitle-2">
            Every story we have published, from the latest features to the archive.
        </p>
    </section>

    {{-- featured section --}}
    @if ($featured)
        <section class="container py-5">
            <div class="mb-2">
                <p class="text-primary fw-medium">FEATURED</p>
            </div>
            <div class="px-3 card border-0 featured-article">
                <div class="row gap-0">
                    <div class="col-md-7 p-0 overflow-hidden shadow">
                        <img src="{{ $featured->cover_image ? asset('storage/' . $featured->cover_image) : asset('assets/images/article_placeholder.png') }}"
                            alt="{{ $featured->name }}" class="rounded-2 w-100 img-fluid hover-zoom">
                    </div>
                    <div class="col-md-5 ps-md-5 px-0 card-body">
                        <p class="mb-2 text-primary category-label small">
                            {{ strtoupper($featured->category) }}</p>
                        <h2 class="card-title fs-1 fw-bold lh-1 font-title">{{ $featured->name }}</h2>
                        <p class="card-text text-muted">
                            {{ $featured->description }}
                        </p>
                        <div class="d-flex flex-wrap gap-2 mb-3 align-items-center">
                            <div class="d-flex gap-2 align-items-center">
                                <img src="{{ $featured->user?->avatar_path ? asset('storage/' . $featured->user?->avatar_path) : asset('assets/images/default_avatar.jpg') }}"
                                    alt="{{ trim($featured->user?->first_name . ' ' . $featured->user?->last_name) }}"
                                    width="400" height="400" class="border rounded-circle avatar">
                                <span
                                    class="fw-medium">{{ trim($featured->user?->first_name . ' ' . $featured->user?->last_name) }}</span>
                            </div>
                            <div>
                                <span class="text-muted small">{{ $featured->created_at->format('F j, Y') }}</span>
                                @if ($featured->read_time)
                                    <span>-</span>
                                    <span class="text-muted small"><i class="bi bi-clock"></i>
                                        {{ $featured->read_time . ' min read' }}</span>
                                @endif
                            </div>
                        </div>
                        <a href="{{ route('web.article', $featured) }}" class="card-link">Read the full story</a>
                    </div>
                </div>
            </div>
            </div>
        </section>
    @endif

    {{-- articles section --}}
    <section class="container py-5">
        <div class="row gy-3 mb-4 align-items-end justify-content-between">
            {{-- categories --}}
            <div class="col-lg-8">
                <p class="text-primary fw-medium">CATEGORIES</p>
                <div class="d-flex flex-wrap gap-2" aria-label="Filter articles by category">
                    <a class="py-2 px-3 fw-bold text-uppercase text-muted border rounded-pill text-decoration-none small {{ !$current_category ? 'active-category' : '' }}"
                        href="{{ route('web.articles') }}">All</a>
                    @foreach ($categories as $category)
                        <a class="py-2 px-3 fw-bold text-uppercase text-muted border rounded-pill text-decoration-none small {{ $current_category === $category->value ? 'active-category' : '' }}"
                            href="{{ route('web.articles', ['category' => $category->value]) }}">{{ $category->value }}</a>
                    @endforeach
                </div>
            </div>

            {{-- search --}}
            <div class="col-lg-4">
                <form method="GET">
                    <div class="input-group">
                        @if ($current_category)
                            <input type="hidden" name="category" value="{{ $current_category }}">
                        @endif
                        <span class="py-2 input-group-text" aria-hidden="true"><i class="bi bi-search"></i></span>
                        <input type="search" class="form-control border-start-0" id="articleSearch" name="search"
                            placeholder="Search stories, authors, topics…" aria-label="Search articles"
                            value="{{ $current_search }}">
                    </div>
                </form>
            </div>
        </div>

        <hr class="mb-4">

        <div class="row gy-5 g-md-3 mb-5">
            @forelse ($articles as $article)
                @include('web._components.article-card', ['article' => $article])
            @empty
                <div class="col-12">
                    <div class="py-5 text-center">
                        <i class="d-block mb-2 fs-1 text-muted bi bi-journal-text" aria-hidden="true"></i>
                        <p class="fw-medium">No articles found.</p>
                        <small class="text-muted">Try a different search or category.</small>
                    </div>
                </div>
            @endforelse
        </div>

        @if ($articles->hasPages())
            {{ $articles->links() }}
        @endif
    </section>

    {{-- most read section --}}
    <section class="container py-5">
        <div class="row">
            <div class="col-lg-4">
                <p class="mb-2 text-primary fw-medium">MOST READ</p>
                <h2 class="mb-3 font-title fw-bold lh-1 display-6">The stories readers keep coming back to</h2>
                <p class="text-body-secondary">
                    A rotating list of the pieces that sparked the most replies, saves, and late-night messages. Some of
                    them are new. Some of them refuse to age.
                </p>
                <a class="btn btn-outline-primary rounded-0" href="{{ route('web.articles') }}">See the full archive</a>
            </div>

            <div class="col-lg-8">
                <ol class="mb-0 list-unstyled">
                    @foreach ($most_read as $item)
                        <li class="d-flex py-3 gap-3 gap-md-4 border-bottom">
                            <span
                                class="font-title fw-bold text-primary fs-3 most-read-rank">0{{ $loop->iteration }}</span>
                            <div>
                                <p class="mb-1 text-primary fw-medium small">
                                    {{ strtoupper($item->category) }}</p>
                                <h3 class="mb-1 fw-bold font-title h5">
                                    <a class="text-dark text-decoration-none most-read-link"
                                        href="{{ route('web.article', $item) }}">{{ $item->name }}</a>
                                </h3>
                                @if ($item->read_time)
                                    <p class="mb-0 text-muted small"><i class="bi bi-clock"></i>
                                        {{ $item->read_time . ' min read' }}</p>
                                @endif
                            </div>
                        </li>
                    @endforeach
                </ol>
            </div>
        </div>
    </section>

    {{-- newsletter section --}}
    @include('web._components.newsletter', [
        'eyebrow' => $cms['newsletter_title'],
        'heading' => $cms['newsletter_heading'],
        'copy' => $cms['newsletter_description'],
    ])
@endsection

@section('page-styles')
    <style>
        .active-category {
            background: var(--bs-primary);
            color: var(--bs-light) !important;
            border: none;
        }

        .most-read-rank {
            min-width: 2.5rem;
            line-height: 1;
        }

        .most-read-link:hover {
            color: var(--bs-primary) !important;
        }
    </style>
@endsection
