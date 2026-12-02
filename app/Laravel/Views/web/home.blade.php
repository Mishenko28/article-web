@extends('web._layouts.main')

@section('page-content')
    @php
        $defaults = [
            'title' => 'The BLOGS.PH Journal',
            'subtitle' => 'Stories about the cities we live in, the things we make, and the ideas that move us.',
            'description' =>
                'An independent magazine covering culture, design, food, architecture, and the quiet corners of everyday life. New stories every week, written by people who care about the details.',
            'button_text' => 'Start reading',
            'hero_image' => 'assets/images/intro_default.jpg',

            'topics_title' => 'EXPLORE TOPICS',
            'topics_heading' => 'Find your corner of the magazine',

            'newsletter_title' => 'The weekly letter',
            'newsletter_heading' => 'Good stories, once a week.',
            'newsletter_description' =>
                'One thoughtful email every Friday: the best of what we published, a few links worth your time, and a note from the editor.',
        ];
        $cms = cms_merge($defaults, $variables);
    @endphp

    <section class="container py-5 text-center intro-section">
        <p class="mt-5 text-primary fw-medium text-uppercase intro-title h6">
            {!! $cms['title'] !!}
        </p>
        <h1 class="m-auto lh-1 text-center fw-bold font-title subtitle display-3">
            {!! $cms['subtitle'] !!}
        </h1>
        <p class="py-3 m-auto text-muted subtitle-2">
            {!! $cms['description'] !!}
        </p>
        <a class="btn btn-lg btn-outline-primary rounded-0" href="{{ route('web.articles') }}">{{ $cms['button_text'] }}</a>
        <div class="pt-5">
            <img src="{{ asset('storage/' . $cms['hero_image']) }}" alt="{{ $cms['title'] }}" width="1600" height="900"
                class="rounded-2 w-100 img-fluid">
        </div>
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
        </section>
    @endif

    {{-- articles section --}}
    <section class="container py-5">
        <div class="d-flex flex-wrap mb-2 gap-2 justify-content-between align-items-end">
            <div>
                <p class="mb-2 text-primary fw-medium">LATEST ARTICLES</p>
                <h2 class="mb-0 font-title fw-bold lh-1 display-6">Fresh from the desk</h2>
            </div>
            <a class="p-0 btn btn-link" href="{{ route('web.articles') }}">View all articles</a>
        </div>

        <div class="row gy-5 g-md-3 mt-4">
            @foreach ($latest as $article)
                @include('web._components.article-card', ['article' => $article])
            @endforeach
        </div>
    </section>

    {{-- trending section --}}
    <section class="container py-5">
        <div class="row">
            <div class="col-lg-4">
                <p class="mb-2 text-primary fw-medium">TRENDING NOW</p>
                <h2 class="mb-3 font-title fw-bold lh-1 display-6">What everyone is reading this week</h2>
                <p class="text-body-secondary">
                    A rotating look at the stories readers are opening, saving, and sending to their group chats. Updated
                    every Monday morning.
                </p>
                <a class="btn btn-outline-primary rounded-0" href="{{ route('web.articles') }}">Browse all articles</a>
            </div>

            <div class="col-lg-8">
                <ol class="mb-0 list-unstyled">
                    @foreach ($trending as $item)
                        <li class="d-flex py-3 gap-3 gap-md-4 border-bottom">
                            <span class="font-title fw-bold text-primary fs-3 trending-rank">0{{ $loop->iteration }}</span>
                            <div>
                                <p class="mb-1 text-primary fw-medium small">
                                    {{ strtoupper($item->category) }}</p>
                                <h3 class="mb-1 fw-bold font-title h5">
                                    <a class="text-dark text-decoration-none trending-link"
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

    {{-- topics section --}}
    <section class="py-5 bg-primary-subtle">
        <div class="container py-4">
            <div class="row g-3 mb-4 align-items-end">
                <div class="col-lg-8">
                    <p class="mb-2 text-primary fw-medium">{{ $cms['topics_title'] }}</p>
                    <h2 class="mb-0 font-title fw-bold lh-1 display-6">{{ $cms['topics_heading'] }}</h2>
                </div>
                <div class="col-lg-4 text-lg-end">
                    <a class="p-0 btn btn-link" href="{{ route('web.articles') }}">See every story</a>
                </div>
            </div>

            <div class="row g-3">
                @foreach ($topics as $topic)
                    <div class="col-6 col-md-3">
                        <a class="d-block p-4 h-100 text-decoration-none bg-white border rounded-2 topic-card"
                            href="{{ route('web.articles', ['category' => $topic['name']]) }}">
                            <i class="text-primary h4 bi {{ $topic['icon'] }}" aria-hidden="true"></i>
                            <h3 class="mt-3 mb-1 fw-bold font-title text-dark h5">{{ $topic['name'] }}</h3>
                            <p class="mb-0 text-muted small">{{ $topic['count'] }}</p>
                        </a>
                    </div>
                @endforeach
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
        .trending-rank {
            min-width: 2.5rem;
            line-height: 1;
        }

        .trending-link:hover {
            color: var(--bs-primary) !important;
        }

        .topic-card {
            transition: transform 0.2s ease, border-color 0.2s ease;
        }

        .topic-card:hover {
            border-color: var(--bs-primary) !important;
            transform: translateY(-3px);
        }
    </style>
@endsection
