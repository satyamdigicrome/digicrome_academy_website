{{--
    Standalone counselling landing page: /talk-to-career-expert

    It does not use layouts.app on purpose. That layout adds the site menu, footer
    and popups, and nothing on this page may lead away except Terms and Privacy.
    Every button with data-open-form opens the popup form on this same page.
--}}
@php
    $css = 'assets/css/landing-counselling.css';
    $js = 'assets/js/landing-counselling.js';
@endphp
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="robots" content="noindex">
    <meta name="theme-color" content="#0b1f4b">
    <title>Digicrome | Book Free Counselling</title>
    <meta name="description"
        content="Talk to an expert counsellor and choose the right course in Data Science, AI or Cyber Security.">
    <link rel="icon" type="image/webp" href="{{ asset('assets/images/fav-icon/icon.webp') }}">
    <link rel="stylesheet" href="{{ asset($css) }}?v={{ @filemtime(public_path($css)) }}">
</head>

<body>
    <header>
        <div class="wrap">
            <img src="{{ asset('assets/images/landing-counselling/digicrome-microsoft.png') }}" width="442"
                height="61" alt="Digicrome in collaboration with Microsoft">
            <button type="button" class="btn sm" data-open-form data-cta="Header">Book free counselling</button>
        </div>
    </header>

    <main>
        <div class="hero">
            <div class="wrap grid">
                <div>
                    <p class="tag">Free career counselling</p>
                    <h1>Which program fits your career?</h1>
                    <p class="lead">Talk to an expert counsellor and choose the right course in Data Science, AI or
                        Cyber Security.</p>
                    <ul class="ticks">
                        <li>Personalized career guidance</li>
                        <li>Industry-oriented learning paths</li>
                        <li>Placement and career guidance</li>
                    </ul>
                    <div class="offer"><b>Year End Offer 2026</b><span>Limited seats available</span></div>
                </div>
                <div class="card" id="hero-form">
                    @include('landing.partials.counselling-form', ['prefix' => 'hero', 'formName' => 'Hero form'])
                </div>
            </div>
        </div>

        <div class="stats">
            <div class="wrap">
                <div><b>450+</b><span>Hiring partners</span></div>
                <div><b>20,000+</b><span>Career transitions</span></div>
                <div><b>Live</b><span>Classes with mentors</span></div>
                <div><b>Free</b><span>Counselling call</span></div>
            </div>
        </div>

        <section>
            <div class="wrap">
                <h2 class="t">Our programs</h2>
                <p class="sub">Not sure which one? Your counsellor will help you pick.</p>
                <div class="progs">
                    @foreach ($programs as $key => $program)
                        <div class="prog">
                            <div><b>{{ $program['short'] ?? $program['name'] }}</b><small>{{ $program['length'] }}</small>
                            </div>
                            <button type="button" data-open-form data-course="{{ $key }}" data-cta="Program details"
                                aria-label="Details: {{ $program['name'] }}">Details &rarr;</button>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        <section style="background:#fff;padding-top:0">
            <div class="wrap">
                <h2 class="t">How free counselling works</h2>
                <p class="sub">Three simple steps.</p>
                <div class="steps">
                    <div class="step"><b>Share your details</b>Tell us which course you are interested in.</div>
                    <div class="step"><b>Get a call</b>Our counsellor calls you on your mobile number.</div>
                    <div class="step"><b>Pick your program</b>Choose the program that fits your career.</div>
                </div>
            </div>
        </section>

        <section style="background:var(--bg)">
            <div class="wrap">
                <h2 class="t">Where our learners work now</h2>
                <p class="sub">Stories shared by Digicrome learners.</p>
                <div class="stories">
                    <div class="story">
                        <div class="who">
                            <div class="av" aria-hidden="true">RM</div>
                            <div><b>Rohit Mudgal</b><small>Data Analyst, Competent Solutions Pvt Ltd.</small></div>
                        </div>
                        <p>Digicrome's guidance and real-world experience made my learning job-ready, and I was
                            selected as a Data Analyst.</p>
                    </div>
                    <div class="story">
                        <div class="who">
                            <div class="av" aria-hidden="true">DB</div>
                            <div><b>Dev Batra</b><small>Executive Analyst, Credent Connect/Care</small></div>
                        </div>
                        <p>The continuous encouragement and industry-oriented training helped me get selected as an
                            Executive Analyst.</p>
                    </div>
                    <div class="story">
                        <div class="who">
                            <div class="av" aria-hidden="true">S</div>
                            <div><b>Shivam</b><small>ML Engineer</small></div>
                        </div>
                        <p>The trainers explained every concept simply and clearly, and the training boosted my
                            confidence in programming.</p>
                    </div>
                </div>
            </div>
        </section>

        <section class="final">
            <div class="wrap">
                <h2>Not sure which course to pick?</h2>
                <p>Book a free counselling call and choose with our counsellor.</p>
                <div class="row">
                    <button type="button" class="btn" data-open-form data-cta="Closing banner">Book free
                        counselling</button>
                    <a class="btn o" href="tel:+911204538125">Call {{ $phone }}</a>
                </div>
            </div>
        </section>
    </main>

    <footer>
        <div class="wrap">
            <div><a href="mailto:info@digicrome.com">info@digicrome.com</a> &nbsp;|&nbsp; 0120-453-8125, 0120-4538104
            </div>
            <div style="margin-top:6px">
                <a href="{{ route('privacy-policy') }}" target="_blank" rel="noopener">Privacy Policy</a> &nbsp;|&nbsp;
                <a href="{{ route('terms-and-conditions') }}" target="_blank" rel="noopener">Terms &amp; Conditions</a>
            </div>
        </div>
    </footer>

    {{-- Fixed bar on phones --}}
    <div class="bar">
        <a class="btn c" href="tel:+911204538125">Call us</a>
        <button type="button" class="btn" data-open-form data-cta="Bottom bar">Book free counselling</button>
    </div>

    <dialog class="pop" id="lead-popup" aria-label="Book free counselling">
        <div class="card pop-card">
            <button type="button" class="pop-x" data-close aria-label="Close">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18" /></svg>
            </button>
            @include('landing.partials.counselling-form', ['prefix' => 'popup', 'formName' => 'Popup form'])
        </div>
    </dialog>

    <script src="{{ asset($js) }}?v={{ @filemtime(public_path($js)) }}" defer></script>
</body>

</html>
