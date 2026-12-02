@extends('web._layouts.main')

@section('page-content')
    @php
        $defaults = [
            'title' => 'About BLOGS.PH',
            'subtitle' => 'A small magazine with a big curiosity about the world around us.',
            'description' =>
                'We publish stories about culture, design, food, architecture, and the people who quietly shape the places we call home. Consider this the long version of our elevator pitch.',
            'button_text' => 'Read our stories',
            'hero_image' => 'assets/images/intro_default.jpg',

            'mission' =>
                '<p>BLOGS.PH exists to make room for the stories that fall between the headlines. We believe a city is best understood through its small rituals: the corner bakery that opens before sunrise, the bench where neighbors argue about basketball, the hand-painted sign above a shop that has outlived three owners. Our mission is to document those details with care, curiosity, and a little bit of stubbornness.</p>',
            'vision' =>
                '<p>We want to build a publication that feels like a good conversation: generous, unhurried, and honest about what it does not know. In the next five years we hope to grow a newsroom of writers and photographers from every region of the country, publish work that outlives the news cycle, and remind readers that paying attention is a form of care.</p>',

            'article_published' => '214k',
            'registered_users' => '121k',
            'letter_subscribers' => '14k',
            'founded_in' => '2022',

            'story_title' => 'OUR STORY',
            'story_heading' => 'From a shared document to a weekly habit.',
            'story_paragraph_1' =>
                '<p>BLOGS.PH started the way a lot of good things do: three friends, one shared document, and a stubborn belief that the stories we cared about were not being told. The first issue went out to forty-two people, most of them relatives.</p>',
            'story_paragraph_2' =>
                '<p>Four years later the magazine is still small by design. We publish fewer stories than we could, edit them more than we probably should, and measure success by the number of readers who finish a piece and send it to someone they love.</p>',

            'milestone1_year' => '2022',
            'milestone1_title' => 'A shared document',
            'milestone1_text' =>
                'Three friends start a weekly email about the places they love. It has forty-two subscribers, most of them relatives.',
            'milestone2_year' => '2023',
            'milestone2_title' => 'The first newsroom',
            'milestone2_text' =>
                'A tiny office above a laundromat becomes home base. The team publishes its hundredth story and celebrates with instant noodles.',
            'milestone3_year' => '2024',
            'milestone3_title' => 'Going regional',
            'milestone3_text' =>
                'Writers from six cities join the roster. The weekly letter crosses ten thousand readers and the inbox becomes a community.',
            'milestone4_year' => '2025',
            'milestone4_title' => 'A wider lens',
            'milestone4_text' =>
                'Photography and long-form essays become permanent sections. The archive passes two hundred stories from across the country.',
            'milestone5_year' => '2026',
            'milestone5_title' => 'Still curious',
            'milestone5_text' =>
                'The magazine turns four, launches a mentorship program for young writers, and keeps the same rule: the story comes first.',

            'values_title' => 'WHAT WE STAND FOR',
            'values_heading' => 'Four things we refuse to compromise on',
            'value1_icon' => 'bi-search',
            'value1_title' => 'Curiosity first',
            'value1_text' =>
                'We ask one more question than we think we need to. The best stories usually live just past the obvious one.',
            'value2_icon' => 'bi-people',
            'value2_title' => 'People over pageviews',
            'value2_text' =>
                'We measure success by whether a reader finishes a story and tells someone about it, not by how fast they clicked.',
            'value3_icon' => 'bi-geo-alt',
            'value3_title' => 'Local, always',
            'value3_text' =>
                'Every story begins somewhere specific. We name the street, the store, and the person who knows the history.',
            'value4_icon' => 'bi-unlock',
            'value4_title' => 'Open by default',
            'value4_text' =>
                'Our process is not a secret. We share drafts, corrections, and the occasional dead end with our readers.',

            'cta_title' => 'WRITE FOR US',
            'cta_heading' => 'Have a story worth telling?',
            'cta_description' =>
                '<p>We work with new and experienced writers alike. Send us a short pitch, a rough draft, or just a question you cannot stop thinking about. We read every message.</p>',
            'cta_button_text' => 'Get in touch',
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

    {{-- mission & vision section --}}
    <section class="container py-5">
        <div class="row gy-5">
            <div class="col-lg-6">
                <h2 class="mb-3 font-title h3">Our mission</h2>
                <div class="mission-vision">
                    {!! $cms['mission'] !!}
                </div>
            </div>
            <div class="col-lg-6">
                <h2 class="mb-3 font-title h3">Our vision</h2>
                <div class="mission-vision">
                    {!! $cms['vision'] !!}
                </div>
            </div>
        </div>
    </section>

    {{-- statistics --}}
    <section class="container py-5">
        <div class="row g-4 py-5 text-center border-top border-bottom">
            <div class="col-6 col-lg-3">
                <div class="mb-0 fw-bold lh-1 text-primary font-title h1">{!! $cms['article_published'] !!}</div>
                <span class="text-uppercase fw-bold text-muted stat-label small">
                    Articles Published
                </span>
            </div>
            <div class="col-6 col-lg-3">
                <div class="mb-0 fw-bold lh-1 text-primary font-title h1">{!! $cms['registered_users'] !!}</div>
                <span class="text-uppercase fw-bold text-muted stat-label small">
                    Registered Users
                </span>
            </div>
            <div class="col-6 col-lg-3">
                <div class="mb-0 fw-bold lh-1 text-primary font-title h1">{!! $cms['letter_subscribers'] !!}</div>
                <span class="text-uppercase fw-bold text-muted stat-label small">
                    Letter Subscribers
                </span>
            </div>
            <div class="col-6 col-lg-3">
                <div class="mb-0 fw-bold lh-1 text-primary font-title h1">{!! $cms['founded_in'] !!}</div>
                <span class="text-uppercase fw-bold text-muted stat-label small">
                    Founded In
                </span>
            </div>
        </div>
    </section>

    {{-- our story --}}
    <section class="container py-5">
        <div class="row">
            <div class="col-lg-5">
                <p class="mb-2 text-primary fw-medium">{{ $cms['story_title'] }}</p>
                <h2 class="mb-3 font-title fw-bold lh-1 display-6">{{ $cms['story_heading'] }}</h2>
                {!! $cms['story_paragraph_1'] !!}
                {!! $cms['story_paragraph_2'] !!}
            </div>

            <div class="col-lg-7">
                <div class="pt-2">
                    @for ($i = 1; $i <= 5; $i++)
                        <div class="d-flex gap-3 gap-md-4">
                            <div class="pt-1 fw-bold text-primary font-title fs-5 timeline-year">
                                {{ $cms["milestone{$i}_year"] }}
                            </div>
                            <div class="flex-grow-1 pb-4 ps-3 ps-md-4 border-start">
                                <h3 class="mb-1 fw-bold h6">{{ $cms["milestone{$i}_title"] }}</h3>
                                <p class="mb-0 text-body-secondary small">{{ $cms["milestone{$i}_text"] }}</p>
                            </div>
                        </div>
                    @endfor
                </div>
            </div>
        </div>
    </section>

    {{-- values --}}
    <section class="py-5 border-top border-bottom bg-white">
        <div class="container py-4">
            <div class="mb-5 mx-auto text-center values-intro">
                <p class="mb-2 text-primary fw-medium">{{ $cms['values_title'] }}</p>
                <h2 class="mb-0 font-title fw-bold lh-1 display-6">{{ $cms['values_heading'] }}</h2>
            </div>

            <div class="row g-4">
                @for ($i = 1; $i <= 4; $i++)
                    <div class="col-md-6 col-lg-3">
                        <span
                            class="d-inline-flex align-items-center justify-content-center rounded-circle bg-primary-subtle text-primary fs-5 value-icon">
                            <i class="bi {{ $cms["value{$i}_icon"] }}" aria-hidden="true"></i>
                        </span>
                        <h3 class="mt-3 mb-2 fw-bold font-title h5">{{ $cms["value{$i}_title"] }}</h3>
                        <p class="mb-0 text-body-secondary small">{{ $cms["value{$i}_text"] }}</p>
                    </div>
                @endfor
            </div>
        </div>
    </section>

    {{-- write for us --}}
    <section class="container pb-5">
        <div class="row justify-content-center">
            <div class="col-lg-9">
                <div class="p-4 p-md-5 text-center rounded-2 bg-primary text-light">
                    <p class="mb-2 fw-medium text-uppercase small cta-eyebrow">{{ $cms['cta_title'] }}</p>
                    <h2 class="mb-3 font-title fw-bold lh-1 display-6">{{ $cms['cta_heading'] }}</h2>
                    <p class="mb-4 mx-auto cta-copy">
                        {!! $cms['cta_description'] !!}
                    </p>
                    <a class="btn btn-lg btn-light rounded-0"
                        href="{{ route('web.contact') }}">{{ $cms['cta_button_text'] }}</a>
                </div>
            </div>
        </div>
    </section>
@endsection

@section('page-styles')
    <style>
        .mission-vision {
            text-align: justify;
        }

        .stat-label {
            letter-spacing: 0.16em
        }

        .description {
            max-width: 620px;
        }

        .timeline-year {
            min-width: 4rem;
        }

        .value-icon {
            width: 52px;
            height: 52px;
        }

        .values-intro {
            max-width: 640px;
        }

        .values-intro h2 {
            text-wrap: balance;
        }

        .cta-eyebrow {
            letter-spacing: 0.16em;
        }

        .cta-copy {
            max-width: 560px;
        }
    </style>
@endsection
