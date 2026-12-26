{{--
Standalone counselling landing page: /book-free-counselling

It does not use layouts.app on purpose. That layout adds the site menu, footer
and popups, and nothing on this page may lead away except Terms and Privacy.
Every button with data-open-form opens the popup form on this same page.
--}}
@php
    $css = 'assets/css/landing-counselling.css';
    $js = 'assets/js/landing-counselling.js';
    $initials = fn($name) => collect(preg_split('/\s+/', trim((string) $name)))
        ->filter()
        ->take(2)
        ->map(fn($part) => mb_strtoupper(mb_substr($part, 0, 1)))
        ->implode('');
@endphp
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="format-detection" content="telephone=no, email=no">
    <meta name="robots" content="noindex">
    <meta name="theme-color" content="#0b1f4b">
    <title>Digicrome | Book Free Counselling</title>
    <meta name="description"
        content="Talk to our counsellor and choose the right course in Data Science, AI or Cyber Security.">
    <link rel="icon" type="image/webp" href="{{ asset('assets/images/fav-icon/icon.webp') }}">
    <link rel="preconnect" href="https://fonts.bunny.net" crossorigin>
    <link rel="stylesheet" href="https://fonts.bunny.net/css?family=red-hat-display:700,800&display=swap">
    <link rel="stylesheet" href="{{ asset('assets/css/google-fonts.css') }}">
    <link rel="stylesheet" href="{{ asset($css) }}?v={{ @filemtime(public_path($css)) }}">
    <meta name="robots" content="noindex, follow">
</head>

<body>
    <header class="bar">
        <div class="wrap bar-in">
            <img class="bar-logo" src="{{ asset('assets/images/footer-logo.webp') }}" width="2914" height="933"
                alt="Digicrome">
            <button type="button" class="btn btn-small" data-open-form data-cta="Header">Book free counselling</button>
        </div>
    </header>

    <main>
        {{-- Hero --}}
        <section class="hero">
            <svg class="hero-rings" viewBox="0 0 900 600" aria-hidden="true">
                <circle cx="330" cy="300" r="230" />
                <circle cx="570" cy="300" r="230" />
            </svg>
            <div class="wrap hero-grid">
                <div class="hero-copy">
                    <p class="collab">
                        <span>In collaboration with</span>
                        <img src="{{ asset('assets/images/landing-counselling/microsoft-white.webp') }}" width="392"
                            height="84" alt="Microsoft">
                    </p>
                    <h1>Which Program Fits your Career?</h1>
                    <p class="hero-lead">Confused About Which Career Path to Choose? Let Our Experts Guide You!</p>
                    <ul class="ticks">
                        <li>Personalized Career Guidance</li>
                        <li>Expert Course Recommendations</li>
                        <li>Industry-Oriented Learning Paths</li>
                        <li>Placement & Career Guidance</li>
                        <li>No Registration Fee for Counselling</li>
                    </ul>
                    <div class="hero-offer"
                        style="margin-top: 24px; padding: 18px 20px; border: 1px solid rgba(255, 255, 255, .45); border-radius: 14px; background: rgba(255, 255, 255, .12); box-shadow: 0 12px 30px rgba(0, 0, 0, .18);">
                        <p style="margin: 0 0 14px; line-height: 1.25;">
                            <span style="display: block; font-size: 24px; font-weight: 800; color: #fff;">Year End Offer
                                2026</span>
                            <span
                                style="display: block; margin-top: 5px; font-size: 16px; font-weight: 700; color: #ffd64a;">Limited
                                seats available</span>
                        </p>
                        <button type="button" class="btn" data-open-form data-cta="Book free counselling">Book Free
                            Counselling</button>
                    </div>
                </div>

                <div class="panel" id="hero-form">
                    <h2>Book free counselling</h2>
                    <p class="panel-sub">Fill in your details and our counsellor will call you.</p>
                    @include('landing.partials.counselling-form', [
                        'prefix' => 'hero',
                        'formName' => 'Hero form',
                        'doneLabel' => 'Send another enquiry',
                    ])
                </div>
            </div>
        </section>

        {{-- Success stories --}}
        @if ($studentStories->isNotEmpty())
            <section class="sec" data-slider aria-label="Success stories">
                <div class="wrap">
                    <div class="sec-head sec-head-row">
                        <div>
                            <h2>Success stories</h2>
                            <p>Where our learners work now, in their own words.</p>
                        </div>
                        @include('landing.partials.counselling-arrows')
                    </div>
                    <div class="track track-stories" data-track tabindex="0" role="group"
                        aria-label="Success stories, scroll sideways">
                        @foreach ($studentStories as $story)
                            <article class="story">
                                <div class="story-who">
                                    <span class="avatar avatar-big">{{ $initials($story->studentname) }}@if ($story->image)
                                        <img src="{{ asset('storage/' . $story->image) }}" alt="" loading="lazy"
                                            onerror="this.remove()">
                                    @endif
                                    </span>
                                    <strong>{{ $story->studentname }}</strong>
                                    <span class="story-role">{{ $story->position }}</span>
                                    <span class="story-at">{{ $story->companyname }}</span>
                                </div>
                                <p class="story-text">
                                    {{ trim(html_entity_decode(strip_tags((string) $story->stoire), ENT_QUOTES | ENT_HTML5)) }}
                                </p>
                            </article>
                        @endforeach
                    </div>
                </div>
            </section>
        @endif
        {{-- How it works --}}
        <section class="sec sec-tight">
            <div class="wrap">
                <div class="steps">
                    <h2>How free counselling works</h2>
                    <ol>
                        <li><strong>Share your details</strong><span>Tell us which course you are interested in.</span>
                        </li>
                        <li><strong>Get a call</strong><span>Our counsellor calls you on your mobile number.</span></li>
                        <li><strong>Choose your course</strong><span>Pick the program that fits your career.</span></li>
                    </ol>
                    <button type="button" class="btn" data-open-form data-cta="How it works">Request a callback</button>
                </div>
            </div>
        </section>

        {{-- LinkedIn reviews. The posts are LinkedIn embeds, so they are locked with "sandbox"
        (its links cannot open a tab or leave the page) and open larger in a popup here. --}}
        @if ($feedbacks->isNotEmpty())
            <section class="sec sec-navy" data-slider aria-label="Student posts on LinkedIn">
                <div class="wrap">
                    <div class="sec-head sec-head-row">
                        <div>
                            <h2>Our learners are making their mark</h2>
                            <p>Certificates and achievements our learners have shared on LinkedIn.</p>
                        </div>
                        @include('landing.partials.counselling-arrows')
                    </div>
                    <div class="track track-posts" data-track tabindex="0" role="group"
                        aria-label="LinkedIn posts, scroll sideways">
                        @foreach ($feedbacks as $feedback)
                            @php
                                $embed = $feedback->iframe_link;
                                $compact = $embed . (str_contains($embed, '?') ? '&' : '?') . 'collapsed=1';
                            @endphp
                            <article class="post">
                                <div class="post-view">
                                    <iframe src="{{ $compact }}" loading="lazy" tabindex="-1"
                                        sandbox="allow-scripts allow-same-origin"
                                        title="LinkedIn post by a Digicrome learner"></iframe>
                                </div>
                                <button type="button" class="post-open" data-open-post="{{ $embed }}"
                                    aria-label="Read full post {{ $loop->iteration }}">Read full post</button>
                            </article>
                        @endforeach
                    </div>
                    <div class="sec-cta">
                        <button type="button" class="btn" data-open-form data-cta="LinkedIn reviews">Start your own
                            journey</button>
                    </div>
                </div>
            </section>
        @endif

        {{-- Testimonials --}}
        @if ($testimonials->isNotEmpty())
            <section class="sec sec-soft" data-slider aria-label="Testimonials">
                <div class="wrap">
                    <div class="sec-head sec-head-row">
                        <div>
                            <h2>What students say about Digicrome</h2>
                            <p>Reviews from our students on Google.</p>
                        </div>
                        @include('landing.partials.counselling-arrows')
                    </div>
                    <div class="track" data-track tabindex="0" role="group" aria-label="Reviews, scroll sideways">
                        @foreach ($testimonials as $testimonial)
                            <article class="review">
                                <div class="review-top">
                                    <span class="stars" role="img" aria-label="{{ $testimonial->rating }} out of 5 stars"
                                        style="--rating: {{ (float) $testimonial->rating }}"></span>
                                    <img src="{{ asset('assets/images/see_what/google_home.svg') }}" width="22" height="22"
                                        loading="lazy" alt="Google review">
                                </div>
                                <p class="review-text" data-clamp>{{ $testimonial->review }}</p>
                                <button type="button" class="more" data-more aria-expanded="false" hidden>Read
                                    more</button>
                                <div class="person">
                                    <span class="avatar">{{ $initials($testimonial->name) }}@if ($testimonial->image)
                                        <img src="{{ asset('storage/' . $testimonial->image) }}" alt="" loading="lazy"
                                            onerror="this.remove()">
                                    @endif
                                    </span>
                                    <div>
                                        <strong>{{ $testimonial->name }}</strong>
                                        <span>{{ $testimonial->profession }}</span>
                                    </div>
                                </div>
                            </article>
                        @endforeach
                    </div>
                    <div class="sec-cta">
                        <button type="button" class="btn" data-open-form data-cta="Testimonials">Talk to a
                            counsellor</button>
                    </div>
                </div>
            </section>
        @endif


        {{-- Closing call to action --}}
        <section class="close">
            <div class="wrap close-in">
                <div>
                    <h2>Not sure which course to pick?</h2>
                    <p>Book a free counselling call and choose with our counsellor.</p>
                </div>
                <button type="button" class="btn btn-navy" data-open-form data-cta="Closing banner">Book free
                    counselling</button>
            </div>
        </section>
    </main>

    <footer class="foot">
        <div class="wrap foot-in">
            <p>info@digicrome.com<br>0120-453-8125, 0120-4538104</p>
            <p>
                <a href="{{ route('privacy-policy') }}" target="_blank" rel="noopener">Privacy Policy</a>
                <a href="{{ route('terms-and-conditions') }}" target="_blank" rel="noopener">Terms &amp; Conditions</a>
            </p>
        </div>
    </footer>

    {{-- Popup form --}}
    <dialog class="pop" id="lead-popup" aria-labelledby="lead-popup-title">
        <div class="pop-card panel">
            <button type="button" class="pop-x" data-close aria-label="Close">
                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M6 6l12 12M18 6L6 18" />
                </svg>
            </button>
            <h2 id="lead-popup-title">Book free counselling</h2>
            <p class="panel-sub">Fill in your details and our counsellor will call you.</p>
            @include('landing.partials.counselling-form', [
                'prefix' => 'popup',
                'formName' => 'Popup form',
                'doneLabel' => 'Close',
            ])
        </div>
    </dialog>

    {{-- Full LinkedIn post, shown without leaving the page --}}
    <dialog class="pop pop-post" id="post-popup" aria-label="LinkedIn post">
        <div class="pop-card">
            <button type="button" class="pop-x" data-close aria-label="Close">
                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M6 6l12 12M18 6L6 18" />
                </svg>
            </button>
            <div class="pop-post-view" data-post-view></div>
            <div class="pop-post-foot">
                <button type="button" class="btn btn-wide" data-open-form data-cta="LinkedIn post popup">Book free
                    counselling</button>
            </div>
        </div>
    </dialog>

    <script src="{{ asset($js) }}?v={{ @filemtime(public_path($js)) }}" defer></script>
</body>

</html>