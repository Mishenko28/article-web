@extends('web._layouts.main')

@section('page-content')
    @php
        $defaults = [
            'title' => 'Contact Blogs.ph',
            'subtitle' => 'Questions, pitches, or just a hello we read everything.',
            'description' =>
                'Whether you have a story idea, a correction, or a question about advertising, the fastest way to reach us is the form below. A real person will get back to you, usually within two business days.',
            'button_text' => 'Read the magazine',
            'hero_image' => 'assets/images/intro_default.jpg',

            'form_heading' => 'Send a message',
            'form_submit_text' => 'Send message',
            'form_note' =>
                'By sending a message you agree to our privacy policy. We never share your details with third parties.',

            'contact_heading' => 'Contact Us',
            'email_label' => 'Email',
            'email' => 'hello@blogs.ph',
            'telephone_label' => 'Telephone',
            'telephone' => '+63 (987) 654 3210',
            'address_label' => 'Address',
            'address' => '12 Mabini Street, Barangay San Roque, Quezon City, Philippines',

            'twitter' => '#',
            'instagram' => '#',
            'linkedin' => '#',
            'facebook' => '#',

            'office_hours' =>
                '<ul class="list-unstyled small"><li class="d-flex mb-1 justify-content-between"><span>Monday – Friday</span><span>8:00 AM – 5:00 PM</span></li><li class="d-flex mb-1 justify-content-between"><span>Saturday</span><span>Closed</span></li><li class="d-flex mb-1 justify-content-between"><span>Sunday</span><span>Closed</span></li></ul>',

            'faq_title' => 'FAQ',
            'faq_heading' => 'Answers to the things people ask us most.',
            'faq_description' =>
                '<p>Can not find what you are looking for? Send us a note using the form above, or email us directly. We keep every message in a folder labeled "read soon," and we mean it.</p>',
            'faq_button_text' => 'Email us directly',
            'faq1_question' => 'How do I pitch a story?',
            'faq1_answer' =>
                'Send a short pitch through the form above. Tell us what the story is, why it matters now, and why you are the right person to tell it. A paragraph is enough. If we are interested, we will ask for a fuller outline.',
            'faq2_question' => 'Do you pay contributors?',
            'faq2_answer' =>
                'Yes. We pay for accepted work, and rates depend on length, reporting, and the format. We are happy to discuss the budget before you start writing so there are no surprises.',
            'faq3_question' => 'Can I republish an article?',
            'faq3_answer' =>
                'Usually, yes. We ask that you wait a few days after publication, credit BLOGS.PH and the author, and link back to the original. Send us a note and we will confirm.',
            'faq4_question' => 'How do I advertise with BLOGS.PH?',
            'faq4_answer' =>
                'We work with a small number of partners each quarter. We prefer long-term collaborations over one-off banners. Email us with a short description of your brand and what you have in mind.',
            'faq5_question' => 'Where are you based?',
            'faq5_answer' =>
                'Our office is in Quezon City, but our writers are spread across the country. We meet in person once a month and on video calls more often than anyone would like.',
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
            <img src="{{ asset('storage/' . $cms['hero_image']) }}" alt="" width="1600" height="900"
                class="rounded-2 w-100 img-fluid">
        </div>
    </section>

    {{-- contact form --}}
    <section class="container py-5">
        <div class="row gy-5">
            <div class="col-lg-7">
                <h2 class="mb-4 font-title h4">{{ $cms['form_heading'] }}</h2>
                <form id="contactForm" method="get">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-medium small" for="contactName">YOUR NAME</label>
                            <input type="text" class="py-2 form-control" id="contactName" name="name"
                                placeholder="Juan Dela Cruz" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-medium small" for="contactEmail">EMAIL ADDRESS</label>
                            <input type="email" class="py-2 form-control" id="contactEmail" name="email"
                                placeholder="juandelacruz@example.com" required>
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-medium small" for="contactSubject">SUBJECT</label>
                            <select class="py-2 form-select" id="contactSubject" name="subject" required>
                                <option value="" selected>Choose a subject…</option>
                                <option>Story pitch</option>
                                <option>Question</option>
                                <option>Advertise with us</option>
                                <option>Report a correction</option>
                                <option>Something else</option>
                            </select>
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-medium small" for="contactMessage">MESSAGE</label>
                            <textarea class="py-2 form-control" id="contactMessage" name="message" rows="6"
                                placeholder="Tell us a little about what you have in mind. Links and drafts are welcome." required></textarea>
                        </div>

                        <div class="col-12">
                            <button type="submit" class="px-4 py-2 btn btn-primary">{{ $cms['form_submit_text'] }}</button>
                            <p class="mt-2 mb-0 text-body-secondary small">
                                {!! $cms['form_note'] !!}
                            </p>
                        </div>
                    </div>
                </form>
            </div>

            <div class="col-lg-5">
                <h2 class="mb-4 font-title h4">{{ $cms['contact_heading'] }}</h2>

                <div class="d-flex gap-3 mb-3">
                    <i class="d-flex flex-shrink-0 text-primary bg-primary-subtle border-0 justify-content-center align-items-center rounded-circle contact-icon bi bi-envelope"
                        aria-hidden="true"></i>
                    <div>
                        <p class="mb-0 fw-semibold small">{{ $cms['email_label'] }}</p>
                        <a class="mb-0 lh-lg small" href="mailto:{{ $cms['email'] }}">{{ $cms['email'] }}</a>
                    </div>
                </div>

                <div class="d-flex gap-3 mb-3">
                    <i class="d-flex flex-shrink-0 text-primary bg-primary-subtle border-0 justify-content-center align-items-center rounded-circle contact-icon bi bi-telephone"
                        aria-hidden="true"></i>
                    <div>
                        <p class="mb-0 fw-semibold small">{{ $cms['telephone_label'] }}</p>
                        <a class="mb-0 text-body-secondary small"
                            href="tel:{{ $cms['telephone'] }}">{{ $cms['telephone'] }}</a>
                    </div>
                </div>

                <div class="d-flex gap-3 mb-4">
                    <i class="d-flex flex-shrink-0 text-primary bg-primary-subtle border-0 justify-content-center align-items-center rounded-circle contact-icon bi bi-geo-alt"
                        aria-hidden="true"></i>
                    <div>
                        <p class="mb-0 fw-semibold small">{{ $cms['address_label'] }}</p>
                        <p class="mb-0 lh-lg text-body-secondary small">{{ $cms['address'] }}</p>
                    </div>
                </div>

                <div class="p-4 border rounded">
                    <h2 class="mb-3 h6">Follow us</h2>
                    <div class="d-flex mb-4 gap-2">
                        <a class="text-primary h3" href="{{ $cms['twitter'] }}" aria-label="BLOGS.PH on X">
                            <i class="bi bi-twitter-x"></i>
                        </a>
                        <a class="text-primary h3" href="{{ $cms['instagram'] }}" aria-label="BLOGS.PH on Instagram">
                            <i class="bi bi-instagram"></i>
                        </a>
                        <a class="text-primary h3" href="{{ $cms['linkedin'] }}" aria-label="BLOGS.PH on LinkedIn">
                            <i class="bi bi-linkedin"></i>
                        </a>
                        <a class="text-primary h3" href="{{ $cms['facebook'] }}" aria-label="BLOGS.PH on Facebook">
                            <i class="bi bi-facebook"></i>
                        </a>
                    </div>
                    <hr>
                    <h3 class="mb-3 h6">Office hours</h3>
                    <div class="contact-values">
                        {!! $cms['office_hours'] !!}
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- faq --}}
    <section class="container py-5">
        <div class="row">
            <div class="col-lg-5">
                <p class="mb-2 text-primary fw-medium">{{ $cms['faq_title'] }}</p>
                <h2 class="mb-3 font-title fw-bold lh-1 display-6">{{ $cms['faq_heading'] }}</h2>
                <p class="text-body-secondary">
                    {!! $cms['faq_description'] !!}
                </p>
                <a class="btn btn-outline-primary rounded-0"
                    href="mailto:{{ $cms['email'] }}">{{ $cms['faq_button_text'] }}</a>
            </div>

            <div class="col-lg-7">
                <div class="accordion" id="contactFaq">
                    @for ($i = 1; $i <= 5; $i++)
                        <div class="accordion-item">
                            <h3 class="accordion-header">
                                <button class="accordion-button {{ $i === 1 ? '' : 'collapsed' }}" type="button"
                                    data-bs-toggle="collapse" data-bs-target="#faq{{ $i }}"
                                    aria-expanded="{{ $i === 1 ? 'true' : 'false' }}"
                                    aria-controls="faq{{ $i }}">
                                    {{ $cms["faq{$i}_question"] }}
                                </button>
                            </h3>
                            <div id="faq{{ $i }}"
                                class="accordion-collapse collapse {{ $i === 1 ? 'show' : '' }}"
                                data-bs-parent="#contactFaq">
                                <div class="accordion-body text-body-secondary">{{ $cms["faq{$i}_answer"] }}</div>
                            </div>
                        </div>
                    @endfor
                </div>
            </div>
        </div>
    </section>
@endsection

@section('page-styles')
    <style>
        .contact-icon {
            width: 44px;
            height: 44px;
        }

        .contact-values>* {
            margin-bottom: 0;
        }
    </style>
@endsection
