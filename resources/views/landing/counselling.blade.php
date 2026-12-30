{{--
    Standalone counselling landing page: /talk-to-career-expert

    It does not use layouts.app on purpose. That layout adds the site menu, footer
    and popups, and nothing on this page may lead away except Terms and Privacy.
    Every button with data-open-form opens the popup form on this same page.
--}}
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
    <style>
/* Counselling landing page (/talk-to-career-expert). Loaded only on that page.
   First part: the "Talk to Career Expert (mobile-first)" design. Second part: popup and form states. */
:root{--navy:#0b1f4b;--navy2:#16306e;--orange:#ff9a14;--ink:#1c2438;--mut:#5a6378;--bg:#f4f7ff}
*{box-sizing:border-box}html{scroll-behavior:smooth}
body{margin:0;font-family:Segoe UI,Helvetica,Arial,sans-serif;color:var(--ink);background:#fff;line-height:1.55;padding-bottom:76px;overflow-x:hidden}
a{color:inherit}img{max-width:100%;height:auto}
.wrap{max-width:1080px;margin:0 auto;padding:0 18px}
header{position:sticky;top:0;z-index:20;background:var(--navy);border-bottom:1px solid #1d3a7a}
header .wrap{display:flex;align-items:center;justify-content:space-between;height:60px}
header img{width:170px;display:block}
.btn{display:inline-block;background:var(--orange);color:#111;font-weight:800;text-decoration:none;border:0;border-radius:10px;padding:14px 22px;font-size:16px;min-height:48px;cursor:pointer;text-align:center}
.btn.sm{padding:10px 14px;font-size:14px;min-height:40px}
.hero{background:var(--navy);color:#fff;padding:22px 0 34px}
.hero .grid{display:grid;gap:22px}
.tag{font-size:13px;color:#c9d4f2;margin:0 0 8px}
h1{font-size:30px;line-height:1.15;margin:0 0 10px;font-weight:800}
.lead{color:#d6def2;margin:0 0 14px;font-size:16px}
.ticks{list-style:none;padding:0;margin:0 0 16px;display:grid;gap:8px;font-size:15px}
.ticks li{padding-left:28px;position:relative}
.ticks li:before{content:"\2713";position:absolute;left:0;top:1px;width:20px;height:20px;border-radius:50%;background:var(--orange);color:#111;font-size:12px;font-weight:800;text-align:center;line-height:20px}
.offer{background:#1b3470;border:1px solid #2c4a93;border-radius:12px;padding:14px 16px;font-size:14px}
.offer b{display:block;font-size:18px;color:#fff}.offer span{color:#ffd27a;font-weight:600}
.card{background:#fff;color:var(--ink);border-radius:16px;padding:20px;box-shadow:0 10px 30px rgba(0,0,0,.25)}
.card h2{margin:0 0 4px;font-size:21px;color:var(--navy)}.card p.s{margin:0 0 14px;color:var(--mut);font-size:14px}
label{display:block;font-size:13px;font-weight:700;margin:12px 0 5px;color:var(--navy)}
input[type=text],input[type=tel],input[type=email],select{width:100%;font:inherit;font-size:16px;min-height:48px;padding:10px 12px;border:1px solid #c8d1ea;border-radius:10px;background:#fff;color:var(--ink)}
input:focus,select:focus{outline:3px solid #ffd9a0;border-color:var(--orange)}
.phone{display:flex}.phone span{display:flex;align-items:center;padding:0 12px;background:#eef2fb;border:1px solid #c8d1ea;border-right:0;border-radius:10px 0 0 10px;font-weight:700;color:var(--navy)}
.phone input{border-radius:0 10px 10px 0}
.cons{display:flex;gap:10px;align-items:flex-start;font-size:13px;color:var(--mut);margin:14px 0}
.cons input{width:22px;height:22px;margin:1px 0 0;flex:none;accent-color:var(--orange)}
.card .btn{width:100%}
.hp{position:absolute;left:-9999px;height:0;overflow:hidden}
.done{text-align:center;padding:20px 6px}.done h3{color:var(--navy);margin:0 0 6px}
.err{color:#b3261e;font-size:13px;margin-top:6px}
.stats{background:var(--bg)}.stats .wrap{display:grid;grid-template-columns:1fr 1fr;gap:0;padding:0}
.stats div{padding:18px 10px;text-align:center;border-bottom:1px solid #dfe5f5}
.stats div:nth-child(odd){border-right:1px solid #dfe5f5}
.stats b{display:block;font-size:24px;color:#17398a}.stats span{font-size:13px;color:var(--mut)}
section{padding:34px 0}section h2.t{font-size:24px;margin:0 0 6px;color:var(--navy)}
.sub{color:var(--mut);margin:0 0 18px}
.progs{display:grid;gap:12px}
.prog{border:1px solid #dfe5f5;border-radius:12px;padding:14px 16px;background:#fff;display:flex;justify-content:space-between;gap:12px;align-items:center}
.prog b{display:block;color:var(--navy);font-size:16px;line-height:1.3}.prog small{color:var(--mut)}
.prog button{flex:none;color:#17398a;font-weight:700;text-decoration:none;font-size:14px;padding:10px 4px;background:none;border:0;font-family:inherit;cursor:pointer;white-space:nowrap}
.steps{display:grid;gap:12px;counter-reset:s}
.step{background:var(--bg);border-radius:12px;padding:16px 16px 16px 64px;position:relative}
.step:before{counter-increment:s;content:counter(s);position:absolute;left:16px;top:14px;width:34px;height:34px;border-radius:50%;background:var(--navy);color:#fff;font-weight:800;text-align:center;line-height:34px}
.step b{display:block;color:var(--navy)}
.stories{display:grid;gap:12px}
.story{border:1px solid #dfe5f5;border-radius:12px;padding:16px;background:#fff}
.who{display:flex;gap:12px;align-items:center;margin-bottom:8px}
.av{width:42px;height:42px;border-radius:50%;background:var(--navy);color:#fff;font-weight:800;display:flex;align-items:center;justify-content:center;flex:none}
.who b{display:block;line-height:1.2}.who small{color:var(--mut)}
.story p{margin:0;font-size:15px}
.final{background:var(--navy);color:#fff;text-align:center}
.final h2{margin:0 0 6px;font-size:24px}.final p{color:#d6def2;margin:0 0 16px}
.final .row{display:grid;gap:10px;max-width:340px;margin:0 auto}
.final .btn.o{background:transparent;color:#fff;border:2px solid #fff}
footer{background:#071535;color:#b9c4e3;font-size:13px;padding:20px 0;text-align:center}
footer a{color:#ffb366}
.bar{position:fixed;left:0;right:0;bottom:0;z-index:30;background:#fff;border-top:1px solid #dfe5f5;padding:10px 12px;display:grid;grid-template-columns:1fr 1.4fr;gap:10px;box-shadow:0 -6px 18px rgba(0,0,0,.12)}
.bar .btn{padding:12px 8px;font-size:15px}.bar .c{background:#fff;color:var(--navy);border:2px solid var(--navy)}
@media(min-width:860px){
 body{padding-bottom:0}.bar{display:none}
 .hero{padding:44px 0 56px}.hero .grid{grid-template-columns:1.1fr .9fr;gap:48px;align-items:start}
 h1{font-size:46px}.lead{font-size:18px}
 .stats .wrap{grid-template-columns:repeat(4,1fr)}.stats div{border-bottom:0;border-right:1px solid #dfe5f5}.stats div:last-child{border-right:0}
 .progs{grid-template-columns:1fr 1fr}.steps{grid-template-columns:repeat(3,1fr)}.stories{grid-template-columns:repeat(3,1fr)}
 .final .row{grid-template-columns:1fr 1fr;max-width:520px}
 header img{width:220px}
}
@media (prefers-reduced-motion:reduce){*{animation:none!important;transition:none!important;scroll-behavior:auto!important}}

/* ---------- Popup, form states and small-screen fixes ---------- */
[hidden]{display:none!important}
html{scrollbar-gutter:stable;-webkit-text-size-adjust:100%}
html:has(dialog[open]){overflow:hidden}
:focus-visible{outline:3px solid var(--orange);outline-offset:2px}
.btn{font-family:inherit;line-height:1.3}
.btn:hover{background:#ffab3d}.bar .c:hover{background:#eef2fb}.final .btn.o:hover{background:var(--navy2)}
.btn:disabled{opacity:.7;cursor:progress}
header .wrap{gap:12px}header img{min-width:0}header .btn{flex:none}
.card{scroll-margin-top:76px}
.err:empty{display:none}
[aria-invalid]{border-color:#b3261e!important}
.done{outline:none}
.pop{width:100%;max-width:none;height:100%;max-height:none;margin:0;padding:16px;border:0;background:transparent;overflow:hidden}
.pop[open]{display:grid;place-items:center}
.pop::backdrop{background:rgba(7,21,53,.74)}
.pop .card{position:relative;width:100%;max-width:440px;max-height:calc(100dvh - 32px);overflow-y:auto;overscroll-behavior:contain}
.pop .card h2{padding-right:44px}
.pop-x{position:absolute;top:12px;right:12px;width:44px;height:44px;display:grid;place-items:center;border:0;border-radius:50%;background:var(--bg);color:var(--navy);cursor:pointer}
.pop-x svg{width:20px;fill:none;stroke:currentColor;stroke-width:2.4;stroke-linecap:round}
.bar{padding-bottom:calc(10px + env(safe-area-inset-bottom))}
.bar .btn{display:flex;align-items:center;justify-content:center}
@media(max-width:380px){header .btn.sm{padding:10px 11px;font-size:13px}}

</style>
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
                    {{-- Lead form for the counselling landing page. Used in the hero and in the popup.
     $prefix keeps the field ids unique, $formName is what the Google Sheet shows. --}}
<form method="post" action="{{ route('landing.counselling.lead') }}" data-lead-form data-phone="{{ $phone }}">
    <h2>Book free counselling</h2>
    <p class="s">Fill in your details and our counsellor will call you.</p>
    <input type="hidden" name="form" value="Hero form">
    <input type="hidden" name="cta" value="Hero form">
    <div class="hp" aria-hidden="true">
        <label>Leave this empty<input type="text" name="hp_note" tabindex="-1" autocomplete="off"></label>
    </div>

    <label for="hero-name">Full name</label>
    <input id="hero-name" type="text" name="name" autocomplete="name" maxlength="100" required
        aria-describedby="hero-name-err">
    <div class="err" id="hero-name-err" data-error-for="name"></div>

    <label for="hero-phone">Mobile number</label>
    <div class="phone"><span>+91</span><input id="hero-phone" type="tel" name="phone" inputmode="numeric"
            autocomplete="tel-national" maxlength="16" placeholder="10-digit number" required
            aria-describedby="hero-phone-err"></div>
    <div class="err" id="hero-phone-err" data-error-for="phone"></div>

    <label for="hero-email">Email</label>
    <input id="hero-email" type="email" name="email" autocomplete="email" maxlength="255" required
        aria-describedby="hero-email-err">
    <div class="err" id="hero-email-err" data-error-for="email"></div>

    <label for="hero-course">Interested course</label>
    <select id="hero-course" name="course" required aria-describedby="hero-course-err">
        <option value="">Select a course</option>
        @foreach ($courseOptions as $key => $name)
            <option value="{{ $key }}">{{ $name }}</option>
        @endforeach
    </select>
    <div class="err" id="hero-course-err" data-error-for="course"></div>

    <label class="cons" style="font-weight:400;margin:14px 0"><input type="checkbox" name="consent" value="1" required
            aria-describedby="hero-consent-err"><span>I agree to be contacted by Digicrome by call, email or
            WhatsApp. <a href="{{ route('privacy-policy') }}" target="_blank" rel="noopener">Privacy
                Policy</a></span></label>
    <div class="err" id="hero-consent-err" data-error-for="consent" style="margin:-6px 0 12px"></div>

    <button class="btn" type="submit"><span data-submit-label>Request a callback</span></button>
    <div class="err" role="alert" data-status></div>
</form>
<div class="done" role="status" data-lead-done tabindex="-1" hidden>
    <h3>Thank you!</h3>
    <p>Our counsellor will call you on your mobile number.</p>
</div>

                </div>
            </div>
        </div>

        <div class="stats">
            <div class="wrap">
                <div><b>450+</b><span>Hiring partners</span></div>
                <div><b>20,000+</b><span>Career transitions</span></div>
                <div><b>Live</b><span>Online Classes</span></div>
                <div><b>Call</b><span>With Expert Advisor</span></div>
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

@php
    $tcLogos = collect($companyLogos)->values();
    $tcRows = $tcLogos->count() > 1
        ? $tcLogos->chunk((int) ceil($tcLogos->count() / 2))
        : collect([$tcLogos]);
@endphp

<section class="tc-section" aria-labelledby="tc-title">
    <div class="tc-panel">
        <div class="tc-head">
            <div>
                <span class="tc-eyebrow"><span class="tc-dot"></span>WHERE OUR LEARNERS GROW</span>
                <h2 id="tc-title" class="tc-title">
                    Our <span class="tc-accent">Alumni</span> at Leading Companies
                </h2>
            </div>
            <p class="tc-sub">Our alumni build successful careers across technology, finance, consulting and many other industries worldwide.</p>
        </div>

        <div class="tc-rows">
            @foreach ($tcRows as $rowIndex => $row)
                <div class="tc-row {{ $rowIndex % 2 ? 'tc-row--reverse' : '' }}">
                    <div class="tc-track" style="--tc-duration: {{ max(30, $row->count() * 3) }}s">
                        @foreach ([false, true] as $isClone)
                            @foreach ($row as $logo)
                                <div class="tc-item" @if ($isClone) aria-hidden="true" @endif>
                                    <img loading="lazy" src="{{ asset('storage/' . $logo->image) }}"
                                        alt="{{ $isClone ? '' : 'Partner company logo' }}" width="140" height="56"
                                        onerror="this.closest('.tc-item').remove()">
                                </div>
                            @endforeach
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<style>
    .tc-section {
        padding: 56px 0;
    }

    .tc-panel {
        position: relative;
        background:
            radial-gradient(circle at 0% 0%, rgba(242, 156, 18, 0.10), transparent 40%),
            radial-gradient(circle at 100% 100%, rgba(26, 20, 71, 0.06), transparent 45%),
            #fffaf3;
        border: 1px solid #f3e6d1;
        border-radius: 24px;
        padding: 44px 0 36px;
        overflow: hidden;
    }

    .tc-head {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        gap: 24px;
        padding: 0 44px;
        margin-bottom: 32px;
    }

    .tc-eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        font-size: 13px;
        font-weight: 600;
        letter-spacing: 0.06em;
        text-transform: uppercase;
        color: #b86e00;
        background: rgba(242, 156, 18, 0.12);
        border-radius: 999px;
        padding: 6px 14px;
        margin-bottom: 14px;
    }

    .tc-dot {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: #f29c12;
        box-shadow: 0 0 0 4px rgba(242, 156, 18, 0.2);
    }

    .tc-title {
        font-size: clamp(1.6rem, 3vw, 2.3rem);
        font-weight: 700;
        line-height: 1.2;
        color: #1a1447;
        text-transform: none;
        margin: 0;
    }

    .tc-accent {
        color: #f29c12;
    }

    .tc-sub {
        max-width: 340px;
        margin: 0;
        font-size: 15px;
        line-height: 1.6;
        color: #5b5873;
    }

    .tc-row {
        overflow: hidden;
        padding: 14px 0;
        -webkit-mask-image: linear-gradient(90deg, transparent, #000 8%, #000 92%, transparent);
        mask-image: linear-gradient(90deg, transparent, #000 8%, #000 92%, transparent);
    }

    .tc-track {
        display: flex;
        align-items: center;
        gap: 18px;
        width: max-content;
        padding-right: 18px; /* matches gap so the loop seam is even */
        will-change: transform;
        animation: tcScroll var(--tc-duration, 60s) linear infinite;
    }

    .tc-row--reverse .tc-track {
        animation-direction: reverse;
    }

    .tc-row:hover .tc-track {
        animation-play-state: paused;
    }

    .tc-item {
        flex: 0 0 auto;
        width: 190px;
        height: 84px;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 14px 22px;
        background: #fff;
        border: 1px solid #efe8dc;
        border-radius: 16px;
        box-shadow: 0 2px 6px rgba(26, 20, 71, 0.04);
        transition: transform .3s ease, box-shadow .3s ease, border-color .3s ease;
    }

    .tc-item:hover {
        transform: translateY(-4px);
        border-color: #f29c12;
        box-shadow: 0 12px 24px rgba(242, 156, 18, 0.18);
    }

    .tc-item img {
        max-width: 100%;
        max-height: 100%;
        width: auto;
        height: auto;
        object-fit: contain;
        /* hide alt text while a lazy logo is still loading */
        color: transparent;
        font-size: 0;
    }

    @keyframes tcScroll {
        from { transform: translateX(0); }
        to { transform: translateX(-50%); }
    }

    @media (max-width: 991.98px) {
        .tc-head {
            flex-direction: column;
            align-items: flex-start;
            gap: 10px;
        }

        .tc-sub {
            max-width: none;
        }
    }

    @media (max-width: 575.98px) {
        .tc-section {
            padding: 36px 0;
        }

        .tc-panel {
            border-radius: 18px;
            padding: 30px 0 24px;
        }

        .tc-head {
            padding: 0 20px;
            margin-bottom: 20px;
        }

        .tc-track {
            gap: 12px;
            padding-right: 12px;
        }

        .tc-item {
            width: 140px;
            height: 66px;
            padding: 10px 16px;
            border-radius: 12px;
        }

        .tc-row {
            padding: 8px 0;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .tc-track {
            animation: none;
        }
    }
</style>


        <section class="final">
            <div class="wrap">
                <h2>Not sure which course to pick?</h2>
                <p>Book a free counselling call and choose with our counsellor.</p>
                <div class="row">
                    <button type="button" class="btn" data-open-form data-cta="Closing banner">Book free
                        counselling</button>
                    <a class="btn o" href="tel:01204538125">Call {{ $phone }}</a>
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
        <a class="btn c" href="tel:01204538125">Call us</a>
        <button type="button" class="btn" data-open-form data-cta="Bottom bar">Book free counselling</button>
    </div>

    <dialog class="pop" id="lead-popup" aria-label="Book free counselling">
        <div class="card pop-card">
            <button type="button" class="pop-x" data-close aria-label="Close">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18" /></svg>
            </button>
            {{-- Lead form for the counselling landing page. Used in the hero and in the popup.
     $prefix keeps the field ids unique, $formName is what the Google Sheet shows. --}}
<form method="post" action="{{ route('landing.counselling.lead') }}" data-lead-form data-phone="{{ $phone }}">
    <h2>Book free counselling</h2>
    <p class="s">Fill in your details and our counsellor will call you.</p>
    <input type="hidden" name="form" value="Popup form">
    <input type="hidden" name="cta" value="Popup form">
    <div class="hp" aria-hidden="true">
        <label>Leave this empty<input type="text" name="hp_note" tabindex="-1" autocomplete="off"></label>
    </div>

    <label for="popup-name">Full name</label>
    <input id="popup-name" type="text" name="name" autocomplete="name" maxlength="100" required
        aria-describedby="popup-name-err">
    <div class="err" id="popup-name-err" data-error-for="name"></div>

    <label for="popup-phone">Mobile number</label>
    <div class="phone"><span>+91</span><input id="popup-phone" type="tel" name="phone" inputmode="numeric"
            autocomplete="tel-national" maxlength="16" placeholder="10-digit number" required
            aria-describedby="popup-phone-err"></div>
    <div class="err" id="popup-phone-err" data-error-for="phone"></div>

    <label for="popup-email">Email</label>
    <input id="popup-email" type="email" name="email" autocomplete="email" maxlength="255" required
        aria-describedby="popup-email-err">
    <div class="err" id="popup-email-err" data-error-for="email"></div>

    <label for="popup-course">Interested course</label>
    <select id="popup-course" name="course" required aria-describedby="popup-course-err">
        <option value="">Select a course</option>
        @foreach ($courseOptions as $key => $name)
            <option value="{{ $key }}">{{ $name }}</option>
        @endforeach
    </select>
    <div class="err" id="popup-course-err" data-error-for="course"></div>

    <label class="cons" style="font-weight:400;margin:14px 0"><input type="checkbox" name="consent" value="1" required
            aria-describedby="popup-consent-err"><span>I agree to be contacted by Digicrome by call, email or
            WhatsApp. <a href="{{ route('privacy-policy') }}" target="_blank" rel="noopener">Privacy
                Policy</a></span></label>
    <div class="err" id="popup-consent-err" data-error-for="consent" style="margin:-6px 0 12px"></div>

    <button class="btn" type="submit"><span data-submit-label>Request a callback</span></button>
    <div class="err" role="alert" data-status></div>
</form>
<div class="done" role="status" data-lead-done tabindex="-1" hidden>
    <h3>Thank you!</h3>
    <p>Our counsellor will call you on your mobile number.</p>
</div>

        </div>
    </dialog>

    <script>
/* Counselling landing page: popup form and lead submit. */
(function () {
    'use strict';

    var params = new URLSearchParams(location.search);
    var UTM = ['utm_source', 'utm_medium', 'utm_campaign', 'utm_content'];
    var leadPopup = document.getElementById('lead-popup');

    function newId() {
        if (window.crypto && crypto.randomUUID) return crypto.randomUUID();
        return 'xxxxxxxx-xxxx-4xxx-8xxx-xxxxxxxxxxxx'.replace(/x/g, function () {
            return Math.floor(Math.random() * 16).toString(16);
        });
    }

    /* "+91 98765 43210" or "098765 43210" -> "9876543210" */
    function cleanPhone(value) {
        return value.replace(/\D+/g, '').replace(/^(?:91|0)(?=\d{10}$)/, '');
    }

    /* ---------- Lead forms ---------- */

    var checks = {
        name: function (f) { return f.name.value.trim().length >= 2 ? '' : 'Please enter your full name.'; },
        phone: function (f) {
            return /^[6-9]\d{9}$/.test(cleanPhone(f.phone.value)) ? '' : 'Please enter a valid 10-digit mobile number.';
        },
        email: function (f) {
            return /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(f.email.value.trim()) ? '' : 'Please enter a valid email address.';
        },
        course: function (f) { return f.course.value ? '' : 'Please select a course.'; },
        consent: function (f) { return f.consent.checked ? '' : 'Please tick this box so we can contact you.'; }
    };

    function setupForm(form) {
        var f = {};
        ['name', 'phone', 'email', 'course', 'consent', 'cta'].forEach(function (key) {
            f[key] = form.querySelector('[name="' + key + '"]');
        });
        var done = form.parentNode.querySelector('[data-lead-done]');
        var status = form.querySelector('[data-status]');
        var button = form.querySelector('[type="submit"]');
        var label = form.querySelector('[data-submit-label]');
        var idleLabel = label.textContent;
        var leadId = newId();
        var busy = false;

        form.noValidate = true;

        function showError(key, text) {
            form.querySelector('[data-error-for="' + key + '"]').textContent = text;
            if (text) f[key].setAttribute('aria-invalid', 'true');
            else f[key].removeAttribute('aria-invalid');
        }

        function showErrors(errors) {
            var first = null;
            Object.keys(checks).forEach(function (key) {
                showError(key, errors[key] || '');
                if (errors[key] && !first) first = f[key];
            });
            if (first) first.focus();
            return !first;
        }

        Object.keys(checks).forEach(function (key) {
            f[key].addEventListener(key === 'course' || key === 'consent' ? 'change' : 'input', function () {
                // Clear an error as soon as it is fixed; do not nag while typing.
                if (f[key].hasAttribute('aria-invalid') && !checks[key](f)) showError(key, '');
            });
        });
        f.phone.addEventListener('blur', function () { f.phone.value = cleanPhone(f.phone.value); });

        function reset() {
            form.reset();
            showErrors({});
            status.textContent = '';
            form.hidden = false;
            done.hidden = true;
            leadId = newId();
        }

        function setBusy(on) {
            busy = on;
            button.disabled = on;
            label.textContent = on ? 'Sending...' : idleLabel;
        }

        form.addEventListener('submit', function (event) {
            event.preventDefault();
            if (busy) return;

            status.textContent = '';
            var errors = {};
            Object.keys(checks).forEach(function (key) {
                var text = checks[key](f);
                if (text) errors[key] = text;
            });
            if (!showErrors(errors)) return;

            var data = new FormData(form);
            data.set('phone', cleanPhone(f.phone.value));
            data.append('lead_id', leadId);
            UTM.forEach(function (key) { data.append(key, (params.get(key) || '').slice(0, 255)); });

            var fallback = 'We could not send your details. Please try again or call ' + form.dataset.phone + '.';
            setBusy(true);

            fetch(form.action, { method: 'POST', body: data, headers: { Accept: 'application/json' } })
                .then(function (response) {
                    return response.json().catch(function () { return {}; }).then(function (body) {
                        if (response.ok && body.ok) {
                            window.dataLayer = window.dataLayer || [];
                            window.dataLayer.push({
                                event: 'lead_form_submit',
                                form_name: 'counselling_lp',
                                course: f.course.value
                            });
                            form.hidden = true;
                            done.hidden = false;
                            done.focus();
                            return;
                        }
                        if (response.status === 422 && body.errors) {
                            var serverErrors = {};
                            Object.keys(body.errors).forEach(function (key) {
                                if (checks[key]) serverErrors[key] = body.errors[key][0];
                            });
                            button.disabled = false;
                            if (!showErrors(serverErrors)) return;
                        }
                        status.textContent = response.status === 429
                            ? 'Too many tries. Please wait a minute, or call ' + form.dataset.phone + '.'
                            : (response.status === 502 && body.message) || fallback;
                    });
                })
                .catch(function () { status.textContent = fallback; })
                .finally(function () { setBusy(false); });
        });

        return {
            fields: f,
            reset: reset,
            isDone: function () { return !done.hidden; },
            isBusy: function () { return busy; }
        };
    }

    var heroForm = setupForm(document.querySelector('#hero-form [data-lead-form]'));
    var popupForm = setupForm(leadPopup.querySelector('[data-lead-form]'));

    // /talk-to-career-expert?course=cyber preselects a course, as on the example page.
    var wanted = params.get('course');
    if (wanted && Array.prototype.some.call(heroForm.fields.course.options, function (o) { return o.value === wanted; })) {
        [heroForm, popupForm].forEach(function (form) { form.fields.course.value = wanted; });
    }

    /* ---------- Popup ---------- */

    var startCourse = popupForm.fields.course.value;
    var lastProgram;

    document.addEventListener('click', function (event) {
        var opener = event.target.closest('[data-open-form]');
        if (opener) {
            if (popupForm.isDone()) popupForm.reset();
            if (!popupForm.isBusy()) {
                // A general button must not keep the course of the last program clicked.
                var course = popupForm.fields.course;
                if (opener.dataset.course || course.value === lastProgram) {
                    course.value = opener.dataset.course || startCourse;
                    lastProgram = opener.dataset.course;
                }
                popupForm.fields.course.dispatchEvent(new Event('change'));
                popupForm.fields.cta.value = opener.dataset.cta;
            }
            leadPopup.showModal();
            leadPopup.querySelector('.pop-card').scrollTop = 0;
            if (!popupForm.isBusy()) popupForm.fields.name.focus();
            return;
        }

        if (event.target.closest('[data-close]')) event.target.closest('dialog').close();
    });

    // Close on a click outside the card, but not when a text selection ends outside it.
    var pressedOutside = false;
    leadPopup.addEventListener('mousedown', function (event) { pressedOutside = event.target === leadPopup; });
    leadPopup.addEventListener('click', function (event) {
        if (pressedOutside && event.target === leadPopup) leadPopup.close();
    });
})();

</script>
</body>

</html>
