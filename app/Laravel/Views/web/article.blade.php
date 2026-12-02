@extends('web._layouts.main')

@section('page-content')
    <article class="container pt-5">
        <header class="d-flex flex-column align-items-center text-center mx-auto">
            <p class="mb-2 text-primary category-label small">
                {{ strtoupper($article->category) }}</p>
            <h1 class="mb-4 fs-1 fw-bold lh-1 title">
                {{ $article->name }}
            </h1>
            <div class="d-flex flex-column gap-2 justify-content-center align-items-center">
                <div class="d-flex flex-wrap gap-2 mb-3 align-items-center justify-content-center">
                    <div class="d-flex gap-2 align-items-center">
                        <img src="{{ $article->user && $article->user->avatar_path ? asset('storage/' . $article->user->avatar_path) : asset('assets/images/default_avatar.jpg') }}"
                            alt="{{ trim($article->user?->first_name . ' ' . $article->user?->last_name) }}" width="400"
                            height="400" class="border rounded-circle avatar-image">
                        <span
                            class="fw-medium">{{ trim($article->user?->first_name . ' ' . $article->user?->last_name) }}</span>
                    </div>
                    <div>
                        <span class="text-muted small">{{ $article->created_at->format('F j, Y') }}</span>
                        @if ($article->read_time)
                            <span>-</span>
                            <span class="text-muted small"><i class="bi bi-clock"></i>
                                {{ $article->read_time . ' min read' }}</span>
                        @endif
                    </div>
                </div>
                <div class="d-flex gap-2">
                    <a class="d-flex m-0 align-items-center justify-content-center text-primary border rounded-circle share-icon h6 h3"
                        href="#" target="_blank" aria-label="Share on X">
                        <i class="bi bi-twitter-x"></i>
                    </a>
                    <a class="d-flex m-0 align-items-center justify-content-center text-primary border rounded-circle share-icon h6 h3"
                        href="#" target="_blank" aria-label="Share on Facebook">
                        <i class="bi bi-facebook"></i>
                    </a>
                    <a class="d-flex m-0 align-items-center justify-content-center text-primary border rounded-circle share-icon h6 h3"
                        href="#" target="_blank" aria-label="Share on LinkedIn">
                        <i class="bi bi-linkedin"></i>
                    </a>
                    <a class="d-flex m-0 align-items-center justify-content-center text-primary border rounded-circle share-icon h6 h3"
                        href="#" target="_blank" aria-label="Copy link">
                        <i class="bi bi-link-45deg"></i>
                    </a>
                </div>
            </div>
        </header>

        {{-- featured image --}}
        <div class="pt-5">
            <img src="{{ $article->cover_image ? asset('storage/' . $article->cover_image) : asset('assets/images/article_placeholder.png') }}"
                alt="{{ $article->name }}" width="1600" height="900" class="shadow rounded-2 w-100 img-fluid">
        </div>
    </article>

    {{-- article body --}}
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="d-flex flex-column gap-3 lead content">
                    {!! $article->content !!}
                </div>
            </div>
        </div>
    </div>

    {{-- previous and next --}}
    <section class="container pb-5">
        <div class="row g-3">
            <div class="col-md-6">
                @if ($prev)
                    <a class="d-block p-4 h-100 bg-white border rounded-2 text-decoration-none prev-next-link"
                        href="{{ route('web.article', $prev) }}">
                        <span class="text-muted small"><i class="bi bi-arrow-left"></i> Previous story</span>
                        <h2 class="mt-2 mb-0 fw-bold font-title text-dark h5">{{ $prev->name }}</h2>
                    </a>
                @else
                    <div class="d-block p-4 h-100 bg-light border rounded-2 text-muted">
                        <span class="small"><i class="bi bi-arrow-left"></i> Previous story</span>
                        <h2 class="mt-2 mb-0 fw-bold font-title text-muted h5">No previous story</h2>
                    </div>
                @endif
            </div>
            <div class="col-md-6 text-md-end">
                @if ($next)
                    <a class="d-block p-4 h-100 bg-white border rounded-2 text-decoration-none prev-next-link"
                        href="{{ route('web.article', $next) }}">
                        <span class="text-muted small">Next story <i class="bi bi-arrow-right"></i></span>
                        <h2 class="mt-2 mb-0 fw-bold font-title text-dark h5">{{ $next->name }}</h2>
                    </a>
                @else
                    <div class="d-block p-4 h-100 bg-light border rounded-2 text-muted text-md-end">
                        <span class="small">Next story <i class="bi bi-arrow-right"></i></span>
                        <h2 class="mt-2 mb-0 fw-bold font-title text-muted h5">No next story</h2>
                    </div>
                @endif
            </div>
        </div>
    </section>

    {{-- Related articles --}}
    @if ($related && $related->count() > 0)
        <section class="container mt-5 pt-4 pb-5">
            <div class="mb-2">
                <p class="text-primary fw-medium">KEEP READING</p>
                <h2>Related articles</h2>
            </div>

            <div class="row g-4">
                @foreach ($related as $relatedArticle)
                    @include('web._components.article-card', ['article' => $relatedArticle])
                @endforeach
            </div>
        </section>
    @endif
@endsection

@section('page-styles')
    <style>
        .content {
            text-align: justify;
        }

        .title {
            max-width: 600px;
        }

        .avatar-image {
            width: 35px;
            height: 35px;
            flex-shrink: 0;
        }

        .share-icon {
            height: 44px;
            width: 44px;
        }

        .pull-quote p {
            font-family: Fraunces;
            line-height: 1.3;
        }

        .prev-next-link {
            transition: border-color 0.2s ease, transform 0.2s ease;
        }

        .prev-next-link:hover {
            border-color: var(--bs-primary) !important;
            transform: translateY(-2px);
        }
    </style>
@endsection
