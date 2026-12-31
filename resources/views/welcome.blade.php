@extends('layouts.app')
@section('title', $meta->title ?? 'Digicrome')
@section('meta_description', $meta->description ?? 'Digicrome')
@section('meta_keywords', $meta->keywords ?? 'Digicrome')
@push('styles')
    {{-- When a banner sits above the hero (components/festive-banner), it is the
         LCP element and preloads its own image; nothing else is preloaded at
         high priority here. --}}
    {{-- Hero image is still above the fold on desktop, but no longer the largest
         paint, so it preloads at normal priority rather than competing. --}}
    <link rel="preload" as="image" href="{{ asset('assets/images/home-one/hero-thumb3.webp') }}">
    {{-- <link rel="preload"  as="image"  href="https://www.digicrome.com/assets/images/home-one/short.webp" type="image/webp" fetchpriority="high"> --}}
    {{-- Homepage layout styles — render-blocking on purpose, loading these
         asynchronously flashes an unstyled page before they apply. --}}
    <link rel="stylesheet" href="{{ asset('assets/css/home.css') }}">
    <style>
        /* Compact home hero and the two card rows beneath it. */
        .hero_area.style-one.home-hero-compact { height: auto !important; min-height: 0; padding: 20px 0 0; margin-top: 0; overflow: visible; }
        .home-hero-compact .hero_content { max-width: 100%; }
        .home-hero-compact .hero_content h5 { margin-bottom: 10px; }
        section.hero_area.style-one.home-hero-compact .hero_content h1 { font-size: clamp(32px, 3.1vw, 45px); line-height: 1.08; font-weight: 600; margin-bottom: 14px; }
        section.hero_area.style-one.home-hero-compact .hero_content > p { font-size: 16px; line-height: 1.55; padding: 6px 0 16px; margin: 0; }
        .home-hero-compact > .container > .row > .col-lg-6:first-child { flex: 0 0 46%; max-width: 46%; }
        .home-hero-compact > .container > .row > .col-lg-6:last-child { flex: 0 0 54%; max-width: 54%; }
        section.hero_area.style-one.home-hero-compact .hero-thumb-wrapper { width: 100%; max-width: 660px; margin-inline: auto; padding-top: 0; }
        section.hero_area.style-one.home-hero-compact .hero-thumb { width: 100%; max-width: 660px; left: 0; }
        section.hero_area.style-one.home-hero-compact .hero-thumb img { max-height: 470px; object-fit: contain; }
        .home-hero-compact .hero-autor-box { transform: scale(.86); transform-origin: bottom right; }
        .home-proof-grid { position: relative; z-index: 2; margin: 4px 0 28px; }
        .home-proof-grid { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); background: #fff; border: 1px solid #f0e8dc; border-radius: 22px; box-shadow: 0 16px 38px rgba(26,20,71,.12); overflow: hidden; }
        .home-proof-card { display: flex; align-items: center; gap: 13px; min-height: 112px; padding: 20px 24px; }
        a.home-proof-campus-tour { position: relative; color: inherit; text-decoration: none; background: linear-gradient(135deg, #fff8ed 0%, #fff 100%); box-shadow: inset 0 0 0 2px rgba(242,156,18,.38); transition: background .2s ease, box-shadow .2s ease, transform .2s ease; }
        a.home-proof-campus-tour .home-proof-value { color: #b86b00; }
        a.home-proof-campus-tour .home-proof-note::after { content: " ↗"; color: #b86b00; font-weight: 700; }
        a.home-proof-campus-tour:hover, a.home-proof-campus-tour:focus-visible { color: inherit; background: #fff1d8; box-shadow: inset 0 0 0 2px #f29c12; }
        a.home-proof-campus-tour:focus-visible { outline: 3px solid #1a1447; outline-offset: -5px; }
        button.home-proof-campus-tour { border: 0; color: inherit; text-align: left; font: inherit; cursor: pointer; background: linear-gradient(135deg, #fff8ed 0%, #fff 100%); transition: background .2s ease, box-shadow .2s ease, transform .2s ease; }
        button.home-proof-campus-tour .home-proof-value { color: #b86b00; }
        button.home-proof-campus-tour:hover, button.home-proof-campus-tour:focus-visible { color: inherit; background: #fff1d8; box-shadow: inset 0 0 0 2px #f29c12; }
        button.home-proof-campus-tour:focus-visible { outline: 3px solid #1a1447; outline-offset: -5px; }
        .home-proof-card + .home-proof-card { border-left: 1px solid #f0e8dc; }
        .home-proof-icon { flex: 0 0 46px; width: 46px; height: 46px; display: grid; place-items: center; border-radius: 13px; color: #f29c12; background: #fff8ed; font-size: 19px; }
        .home-proof-value { margin: 0; color: #17172a; font-size: 25px; line-height: 1.05; font-weight: 750; }
        .home-proof-label { margin: 5px 0 0; color: #303044; font-size: 14px; line-height: 1.25; font-weight: 600; }
        .home-proof-note { margin: 3px 0 0; color: #747488; font-size: 12px; line-height: 1.3; }
        /* Hero download buttons */
        section.hero_area.style-one.home-hero-compact .hero-download-actions { display: flex; flex-wrap: wrap; gap: 12px; }
        section.hero_area.style-one.home-hero-compact .hero-download-actions .hero-btn { margin: 0; }
        section.hero_area.style-one.home-hero-compact .hero-download-actions .hero-btn a { display: flex; align-items: center; justify-content: center; gap: 8px; min-height: 48px; padding: 12px 24px; border-radius: 10px; font-family: 'Inter', sans-serif; font-size: 14px; font-weight: 600; line-height: 1.2; white-space: nowrap; }
        section.hero_area.style-one.home-hero-compact .hero-download-actions .hero-btn a::before { border-radius: 10px; }
        section.hero_area.style-one.home-hero-compact .hero-download-actions .hero-btn a i { display: inline-block !important; margin: 0; font-size: 14px; }
        @media (max-width: 575.98px) {
            /* Equal halves; they stack by themselves if a screen is too narrow. */
            section.hero_area.style-one.home-hero-compact .hero-download-actions { width: 100%; gap: 8px; }
            section.hero_area.style-one.home-hero-compact .hero-download-actions .hero-btn { flex: 1 1 0; min-width: max-content; }
            section.hero_area.style-one.home-hero-compact .hero-download-actions .hero-btn a { gap: 6px; min-height: 46px; padding: 12px 8px; text-transform: none; }
        }
        @media (min-width: 992px) {
            .home-hero-compact > .container > .row { min-height: 0; }
            .home-hero-compact .hero-rating-box { display: none !important; }
        }
        @media (max-width: 991.98px) {
            .hero_area.style-one.home-hero-compact { height: auto !important; padding: 16px 0 0; }
            .home-hero-compact > .container > .row > .col-lg-6:first-child,
            .home-hero-compact > .container > .row > .col-lg-6:last-child { flex: 0 0 100%; max-width: 100%; }
            section.hero_area.style-one.home-hero-compact .hero-thumb-wrapper { max-width: 560px; }
            section.hero_area.style-one.home-hero-compact .hero-thumb { max-width: 560px; }
            section.hero_area.style-one.home-hero-compact .hero-thumb img { max-height: 400px; }
            .home-proof-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .home-proof-card:nth-child(3) { border-left: 0; border-top: 1px solid #f0e8dc; }
            .home-proof-card:nth-child(4) { border-top: 1px solid #f0e8dc; }
        }
        @media (max-width: 575.98px) {
            .hero_area.style-one.home-hero-compact { padding-top: 0; }
            section.hero_area.style-one.home-hero-compact .hero-thumb-wrapper { margin-top: 100px !important; }
            section.hero_area.style-one.home-hero-compact .hero_content h1 { font-size: 32px; }
            section.hero_area.style-one.home-hero-compact .hero_content > p { font-size: 14px; }
            .home-proof-card { min-height: 90px; padding: 13px 11px; gap: 9px; }
            .home-proof-icon { flex-basis: 36px; width: 36px; height: 36px; font-size: 15px; }
            .home-proof-value { font-size: 21px; }
            .home-proof-label { font-size: 12px; }
            .home-proof-note { font-size: 10px; }
        }
    </style>

    {{-- Offer banner. Above the fold, so these rules belong in the head. --}}
    <style>
        .id-offer {
            padding: 12px 0 4px;
        }

        /* Animated tricolour edge */
        .id-offer__frame {
            padding: 3px;
            border-radius: 20px;
            background: linear-gradient(120deg, #ff9933, #ffffff, #138808, #ff9933);
            background-size: 300% 300%;
            animation: idOfferBorder 9s ease infinite;
        }

        .id-offer__inner {
            /* CTA hotspot, measured off the mobile artwork */
            --cta-left: 34.22%;
            --cta-top: 89.34%;
            --cta-w: 31.56%;
            --cta-h: 7.99%;

            position: relative;
            border-radius: 17px;
            overflow: hidden;
            cursor: pointer;
            background: #fdf4e3;
            box-shadow: 0 12px 30px rgba(26, 20, 71, .18);
            transition: transform .35s ease, box-shadow .35s ease;
            animation: idOfferIn .7s cubic-bezier(.22, .9, .3, 1) both;
        }

        .id-offer__inner:hover {
            transform: translateY(-4px);
            box-shadow: 0 18px 40px rgba(26, 20, 71, .26);
        }

        /* Light sweep across the artwork */
        .id-offer__inner::after {
            content: "";
            position: absolute;
            inset: 0;
            background: linear-gradient(105deg, transparent 42%, rgba(255, 255, 255, .5) 50%, transparent 58%);
            transform: translateX(-120%);
            animation: idOfferShine 5s ease-in-out 1.4s infinite;
            pointer-events: none;
        }

        /* aspect-ratio reserves the height before the image decodes, so the
           hero below never jumps. One ratio per artwork. */
        .id-offer__img {
            display: block;
            width: 100%;
            height: auto;
            aspect-ratio: 900 / 563;
        }

        /* Real, focusable button sitting exactly on the drawn "Enroll Now" pill.
           Transparent so the artwork shows through — the glow is the affordance. */
        .id-offer__cta {
            position: absolute;
            left: var(--cta-left);
            top: var(--cta-top);
            width: var(--cta-w);
            height: var(--cta-h);
            padding: 0;
            border: 0;
            background: transparent;
            border-radius: 999px;
            cursor: pointer;
        }

        .id-offer__cta::before {
            content: "";
            position: absolute;
            inset: -5px;
            border-radius: 999px;
            box-shadow: 0 0 0 0 rgba(242, 156, 18, .7);
            animation: idOfferPulse 2.4s ease-out infinite;
        }

        .id-offer__cta:hover::before {
            animation: none;
            box-shadow: 0 0 0 6px rgba(242, 156, 18, .35);
        }

        .id-offer__cta:focus-visible {
            outline: 3px solid #1a1447;
            outline-offset: 4px;
        }

        .id-offer__cta-label {
            position: absolute;
            width: 1px;
            height: 1px;
            padding: 0;
            margin: -1px;
            overflow: hidden;
            clip: rect(0, 0, 0, 0);
            white-space: nowrap;
            border: 0;
        }

        @keyframes idOfferBorder {
            0%, 100% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
        }

        @keyframes idOfferIn {
            from { opacity: 0; transform: translateY(18px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes idOfferShine {
            0% { transform: translateX(-120%); }
            35%, 100% { transform: translateX(120%); }
        }

        @keyframes idOfferPulse {
            0% { box-shadow: 0 0 0 0 rgba(242, 156, 18, .7); }
            70% { box-shadow: 0 0 0 14px rgba(242, 156, 18, 0); }
            100% { box-shadow: 0 0 0 0 rgba(242, 156, 18, 0); }
        }

        @media (min-width: 768px) {
            .id-offer {
                padding: 18px 0 6px;
            }

            .id-offer__inner {
                /* CTA hotspot, measured off the desktop artwork */
                --cta-left: 75.56%;
                --cta-top: 85.59%;
                --cta-w: 21.50%;
                --cta-h: 8.93%;
            }

            .id-offer__img {
                aspect-ratio: 1600 / 694;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .id-offer__frame,
            .id-offer__inner,
            .id-offer__inner::after,
            .id-offer__cta::before {
                animation: none;
            }

            .id-offer__inner {
                transition: none;
            }

            .id-offer__inner::after {
                display: none;
            }
        }
        @media (max-width: 767.98px) {
            .id-offer {
                margin-top: 110px;
            }
            .hero_area{
                height: 687px;
            }
        }
    </style>
@endpush
@push('scripts')
    <script>
        let modalSource = null;
        window.addEventListener('load', function() {
            setTimeout(function() {
                // Don't interrupt the gift animation, or reset the source of a
                // form the visitor has already opened themselves.
                if (document.querySelector('dialog[open]') ||
                    document.getElementById('formModal').style.display === 'block') return;
                openModal();
            }, 3000);
        });
        function openModal(source, title) {
            const sourceInput = document.querySelector('#formModal input[name="source"]');
            if (sourceInput) {
                sourceInput.value = (typeof source === 'string' && source) ? source : 'Website(Home Page)';
            }
            const heading = document.querySelector('#formModal h3');
            if (heading) {
                heading.dataset.defaultTitle = heading.dataset.defaultTitle || heading.textContent;
                heading.textContent = title || heading.dataset.defaultTitle;
            }
            document.getElementById("formModal").style.display = "block";
        }

        // function openIndependenceOfferModal() {
        //     openModal('Website Home Page Special Offer');
        // }

        function openPlacementModal() {
            const PlacementsourceInput = document.querySelector('#placementformModal input[name="source"]');
            if (PlacementsourceInput) {
                PlacementsourceInput.value = 'Placement Report Website';
            }
            document.getElementById("placementformModal").style.display = "block";
        }

        function closePlacementModal() {
            document.getElementById("placementformModal").style.display = "none";
        }

        function closeModal() {
            document.getElementById("formModal").style.display = "none";
        }
        window.onclick = function(event) {
            const modal = document.getElementById("formModal");
            const placementModal = document.getElementById("placementformModal");
            if (event.target === modal) {
                modal.style.display = "none";
            }
            if (event.target === placementModal) {
                placementModal.style.display = "none";
            }
        };
        document.addEventListener('DOMContentLoaded', function() {
            const formfilled = document.getElementById('placementprofessionalForm');
            if (formfilled) {
                formfilled.addEventListener('submit', function() {
                    window.open("{{ asset('assets/images/certificate/Digicrome Company Profile.pdf') }}",
                        "_blank");
                });
            }
            const heroImage = document.querySelector('.hero-section img');
            if (heroImage) {
                heroImage.addEventListener('click', openModal);
            }
        });

        // Embedded players and autoplay video are the heaviest things on this page
        // and all of them sit below the fold. Attach their sources only once they
        // are about to be seen, so they stay out of the initial page load.
        function activateDeferredMedia(el) {
            if (el.dataset.activated) return;
            el.dataset.activated = '1';

            if (el.tagName === 'IFRAME') {
                el.src = el.dataset.src;
                return;
            }

            const source = document.createElement('source');
            source.src = el.dataset.src;
            source.type = 'video/mp4';
            el.appendChild(source);
            el.load();
            const started = el.play();
            if (started) started.catch(function() {});
        }

        function observeDeferredMedia() {
            const targets = document.querySelectorAll(
                '.js-deferred-iframe[data-src]:not([data-activated]), .js-deferred-video[data-src]:not([data-activated])'
            );
            if (!targets.length) return;

            if (!('IntersectionObserver' in window)) {
                targets.forEach(activateDeferredMedia);
                return;
            }

            const observer = new IntersectionObserver(function(entries, obs) {
                entries.forEach(function(entry) {
                    if (!entry.isIntersecting) return;
                    activateDeferredMedia(entry.target);
                    obs.unobserve(entry.target);
                });
            }, {
                rootMargin: '300px 0px'
            });

            targets.forEach(function(el) {
                observer.observe(el);
            });
        }

        document.addEventListener('DOMContentLoaded', observeDeferredMedia);
    </script>
@endpush
@section('content')
    {{-- <section class="id-offer" aria-label="Independence Day special offer">
        <div class="container">
            <div class="id-offer__frame">
                <div class="id-offer__inner" onclick="openIndependenceOfferModal()">
                    <picture>
                        <source media="(min-width: 768px)"
                            srcset="{{ asset('assets/images/offer-banner.webp') }}">
                        <img class="id-offer__img" src="{{ asset('assets/images/offer-banner-mob.webp') }}"
                            width="900" height="563" fetchpriority="high" loading="eager" decoding="async"
                            alt="Digicrome special offer"
                            title="Digicrome special offer">
                    </picture>
                </div>
            </div>
        </div>
    </section> --}}
    {{-- Festive banner (click opens the enquiry form). Renders nothing outside the dates in config/festive.php --}}
    @include('components.festive-banner')
    <section class="hero_area style-one d-flex align-items-center home-hero-compact">
        {{-- Festive light canopy: renders nothing outside the dates in config/festive.php --}}
        {{-- @include('components.festive-lights') --}}
        <div class="container">
            <div class="row align-items-center flex-column-reverse flex-lg-row">
                <div class="col-lg-6">
                    <div class="hero_content">
                        <h5><i class="bi bi-check2"></i><strong>One Click. </strong>Endless Career Possibilities</h5>
                        <h1 class="text-capitalize">india's leading institute for <span style="background: linear-gradient(135deg, #FFC76B 0%, #F8A428 50%, #C96B00 100%); -webkit-background-clip: text; background-clip: text; -webkit-text-fill-color: transparent;">next-gen</span> technology</h1>
                        @if ($userCountry === 'India')
                            <div style="text-align: left; margin: 10px 0; width: 60%;">
                                <div
                                    style="display: inline-block; background-color: #FCFCFCBA; padding: 10px 15px; border: 1px solid #ccc; border-radius: 6px;">
                                    <small style="font-size: 14px; color: #555;">In collaboration with</small>
                                    <img loading="lazy"src="{{ asset('assets/images/ds-withai-course/msblack.webp') }}"
                                        class="ds-logo lazyload" alt="Microsoft Logo" title="Microsoft logo"
                                        style="width: 100%; height: auto; margin-top: 5px;">
                                </div>
                            </div>
                        @endif
                        <p>Industry-focused courses in Data Science, AI, ML & Cybersecurity to build skills and advance your tech career.</p>
                        <div class="hero-button d-flex flex-wrap" style="row-gap: 14px;">
                            <div class="hero-download-actions">
                            <div class="hero-btn">
                                <a href="javascript:void(0);" onclick="openPlacementModal();">Placement Report<i
                                        class="fa-solid fa-download"></i></a>
                            </div>
                            <div class="hero-btn">
                                <a href="javascript:void(0);" onclick="openModal('Download Syllabus Home Page', 'Download Syllabus');">Download Syllabus<i
                                        class="fa-solid fa-download"></i></a>
                            </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="hero-thumb-wrapper">
                        <div class="hero-thumb">
                            <img width="600" height="400" loading="eager" decoding="async"
                                src="{{ asset('assets/images/home-one/hero-thumb3.webp') }}" alt="Digicrome thumb"
                                title="Digicrome thumb">
                        </div>
                        <div class="hero-arrow-shape">
                            <img loading="lazy" src="{{ asset('assets/images/home-one/hero-arrow.webp') }}"
                                alt="digicrome arrow" title="Digicrome arrow">
                        </div>
                        {{-- <div class="hero-dot-shape">
                            <img fetchpriority="high" loading="eager" decoding="async"
                                style="width: 306px; height: auto;   transform: translate(70px, -209px);"
                                src="{{ asset('assets/images/home-one/short.webp') }}" alt="digicrome dot"
                                title="digicrome dot">
                        </div> --}}
                        {{-- <div class="hero-shape3 bounce-animate-3">
                            <img loading="lazy"src="{{ asset('assets/images/home-one/hero-shape3.webp') }}"
                                alt="digicrome shape" title="digicrome shape">
                        </div> --}}
                        <div class="hero-autor-box">
                            <div class="autor-thumb">
                                <img loading="lazy"src="{{ asset('assets/images/home-one/hero-autor.webp') }}"
                                    alt="digicrome autor" title="digicrome author">
                            </div>
                            <div class="hero-autor-content">
                                <span class="counter">130</span>
                                <span>+</span>
                                <p>Expert Instructor</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="home-proof-grid" aria-label="Digicrome ratings, learners, and campus tour">
                <article class="home-proof-card"><span class="home-proof-icon"><i class="fa-solid fa-users" aria-hidden="true"></i></span><div><p class="home-proof-value">20k+</p><p class="home-proof-label">Successful Learners</p><p class="home-proof-note">Building career-ready skills</p></div></article>
                <article class="home-proof-card"><span class="home-proof-icon"><i class="fa-solid fa-star" aria-hidden="true"></i></span><div><p class="home-proof-value">4.8 / 5</p><p class="home-proof-label">Learner Rating</p><p class="home-proof-note">Based on learner ratings</p></div></article>
                <article class="home-proof-card"><span class="home-proof-icon"><i class="fa-solid fa-users" aria-hidden="true"></i></span><div><p class="home-proof-value">450+</p><p class="home-proof-label">Hiring Partners</p><p class="home-proof-note">Building skills for career growth</p></div></article>
                <button type="button" class="home-proof-card home-proof-campus-tour" data-bs-toggle="modal" data-bs-target="#campusTourModal" aria-label="Play the Digicrome campus tour video">
                    <span class="home-proof-icon"><i class="fa-solid fa-play" aria-hidden="true"></i></span>
                    <span><span class="home-proof-value d-block">Campus Tour</span><span class="home-proof-label d-block">Explore Digicrome</span><span class="home-proof-note d-block">Watch our campus video</span></span>
                </button>
            </div>
        </div>
        <div class="modal fade campus-tour-modal" id="campusTourModal" tabindex="-1" aria-labelledby="campusTourModalTitle" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h2 class="modal-title" id="campusTourModalTitle">Digicrome Campus Tour</h2>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close campus tour"></button>
                    </div>
                    <div class="campus-tour-player-wrap">
                        <iframe id="campusTourPlayer" title="Digicrome campus tour" src="about:blank" data-video-src="https://player.vimeo.com/video/1166319733?autoplay=1&amp;title=0&amp;byline=0&amp;portrait=0&amp;playsinline=1" allow="autoplay; fullscreen; picture-in-picture" allowfullscreen loading="lazy"></iframe>
                    </div>
                </div>
            </div>
        </div>
        <style>
            .campus-tour-modal .modal-dialog { width: min(90vw, 420px); max-width: 420px; }
            .campus-tour-modal .modal-content { overflow: hidden; border: 1px solid rgba(255,255,255,.16); border-radius: 18px; color: #fff; background: #10102b; box-shadow: 0 24px 70px rgba(0,0,0,.45); }
            .campus-tour-modal .modal-header { position: relative; display: flex; align-items: center; justify-content: flex-start; min-height: 52px; padding: 10px 52px 10px 18px; border: 0; background: #171341; }
            .campus-tour-modal .modal-title { max-width: 100%; margin: 0; padding-right: 4px; color: #fff; font-size: 15px; font-weight: 700; }
            .campus-tour-modal .btn-close { position: absolute; top: 50%; right: 16px; margin: 0; transform: translateY(-50%); }
            .campus-tour-player-wrap { width: 100%; aspect-ratio: 9 / 16; max-height: calc(100dvh - 100px); background: #05050c; }
            .campus-tour-player-wrap iframe { display: block; width: 100%; height: 100%; border: 0; }
            @media (max-width: 575.98px) { .campus-tour-modal .modal-dialog { width: min(88vw, 390px); } }
        </style>
        <script>
            (function () {
                var modal = document.getElementById('campusTourModal');
                var player = document.getElementById('campusTourPlayer');
                if (!modal || !player) return;

                modal.addEventListener('show.bs.modal', function () {
                    player.src = player.getAttribute('data-video-src');
                });
                modal.addEventListener('hidden.bs.modal', function () {
                    player.src = 'about:blank';
                });
            })();
        </script>
    </section>
    {{-- Festive greeting + quotes. Renders nothing outside the dates in config/festive.php --}}
    {{-- @include('components.festive-greeting') --}}
    {{-- <section class="ai-banner-section">

        <div class="connect-btn-wrapper">
            <a href="#" class="connect-btn">Connect With Us</a>
        </div>

        <img src="{{ asset('assets/images/home-one/ai-summit.webp') }}" alt="AI Summit Banner" class="ai-banner-img">
    </section> --}}
    <div class="container">
        <x-trusted-companies :companyLogos="$companyLogos" />
    </div>
    @if (count($videos) > 0)
        <section class="custom-testimonial-section">
            <div class="container-fluid bg-image-section">
                <div class="container">
                    <div class="row py-5 align-items-start">
                        <div class="col-lg-3 order-1 order-lg-1 mb-4 mb-lg-0">
                            <h2 class="section-title">Our 3 Steps</h2>
                            <p class="section-sub">Recruitment Process</p>
                            <div class="steps-wrapper">
                                <div class="step-item">
                                    <div class="step-icon blue">
                                        <i class="fa-solid fa-user"></i>
                                    </div>
                                    <div class="step-content">
                                        <h3>Profile Building</h3>
                                        <small>Strong ATS-Friendly Resume</small>
                                        <small>Optimize LinkedIn Profile</small>
                                    </div>
                                </div>
                                <div class="step-item">
                                    <div class="step-icon orange">
                                        <i class="fa-solid fa-comments"></i>
                                    </div>
                                    <div class="step-content">
                                        <h3>Mock Interviews</h3>
                                        <small>Technical Interviews</small>
                                        <small>Interview Strategy</small>
                                    </div>
                                </div>
                                <div class="step-item">
                                    <div class="step-icon green">
                                        <i class="fa-solid fa-briefcase"></i>
                                    </div>
                                    <div class="step-content">
                                        <h3>Right Opportunity</h3>
                                        <small>Job Mapping</small>
                                        <small>Interview Scheduling</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6 order-2 order-lg-2">
                            <h2 class="interview-highlight" aria-label="Get unlimited interview opportunities">
                                <span class="interview-highlight-get">Get</span>
                                <span class="interview-highlight-copy">
                                    <span>unlimited</span>
                                    <span>interview</span>
                                    <span>opportunities</span>
                                </span>
                            </h2>
                            <div class="swiper mySwiper">
                                <div class="swiper-wrapper">

                                    @foreach ($videos as $video)
                                        <div class="swiper-slide">
                                            <div class="gif-wrapper" data-bs-toggle="modal"
                                                data-bs-target="#youtubeModal"
                                                data-youtube="https://www.youtube.com/embed/{{ $video->video_link }}">

                                                <div class="gif-container">
                                                    {{-- Sources are attached on scroll: autoplay video downloads
                                                         immediately otherwise, one file per slide. --}}
                                                    <video class="gif-img js-deferred-video" loop muted playsinline
                                                        preload="none"
                                                        data-src="{{ asset('storage/' . $video->image) }}"
                                                        poster="{{ asset('storage/' . $video->image) }}"></video>

                                                    <div class="play-btn">▶</div>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 order-3 order-lg-3 mt-5 mt-lg-0">
                            <h2 class="section-title">Beyond Courses:</h2>
                            <p class="section-sub">Additional Support We Provide</p>
                            <div class="beyond-grid">
                                <div class="beyond-box">
                                    <i class="fa-brands fa-github"></i>
                                    <span>Github Profile</span>
                                </div>
                                <div class="beyond-box">
                                    <i class="fa-brands fa-linkedin"></i>
                                    <span>LinkedIn Profile</span>
                                </div>
                                <div class="beyond-box">
                                    <i class="fa-solid fa-file-lines"></i>
                                    <span>Resume Writing</span>
                                </div>
                                <div class="beyond-box">
                                    <i class="fa-solid fa-user-check"></i>
                                    <span>Soft Skills</span>
                                </div>
                                <div class="beyond-box">
                                    <i class="fa-solid fa-clipboard-list"></i>
                                    <span>Interview Preparation</span>
                                </div>
                                <div class="beyond-box">
                                    <i class="fa-solid fa-folder-open"></i>
                                    <span>Live Projects</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 order-4 testimonial-cta">
                            <button type="button" class="testimonial-cta-btn"
                                onclick="openModal('Home Page Testimonial Section', 'Talk to a Career Expert');">
                                Talk to a Career Expert
                                <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal fade" id="youtubeModal" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered custom-youtube-dialog">
                    <div class="youtube-modal-box">
                        <button type="button" class="btn-close btn-close-white custom-close-btn" data-bs-dismiss="modal"
                            aria-label="Close"></button>
                        <div class="youtube-video-wrapper">
                            <iframe id="youtubePlayer" loading="lazy" src="" frameborder="0"
                                allow="autoplay; encrypted-media" allowfullscreen></iframe>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <style>
            .custom-testimonial-section .testimonial-cta {
                margin-top: 28px;
                text-align: center;
            }

            .custom-testimonial-section .testimonial-cta-btn {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                gap: 10px;
                min-height: 50px;
                padding: 13px 30px;
                border: 0;
                border-radius: 10px;
                color: #1a1447;
                background: #fff;
                box-shadow: 0 10px 26px rgba(7, 8, 35, .28);
                font-family: 'Inter', sans-serif;
                font-size: 16px;
                font-weight: 700;
                line-height: 1.2;
                cursor: pointer;
                transition: background .2s ease, transform .2s ease;
            }

            .custom-testimonial-section .testimonial-cta-btn:hover,
            .custom-testimonial-section .testimonial-cta-btn:focus-visible {
                background: #ffc135;
                transform: translateY(-2px);
            }

            .custom-testimonial-section .testimonial-cta-btn:focus-visible {
                outline: 3px solid #fff;
                outline-offset: 3px;
            }

            @media (max-width: 575.98px) {
                .custom-testimonial-section .testimonial-cta {
                    margin-top: 20px;
                }

                .custom-testimonial-section .testimonial-cta-btn {
                    width: 100%;
                    font-size: 15px;
                }
            }

            .custom-testimonial-section .bg-image-section {
                background:
                    linear-gradient(90deg, rgba(242, 159, 26, 0.85), rgba(26, 20, 71, 0.9)),
                    image-set(url('{{ asset('assets/images/testimonial-bg.avif') }}') type("image/avif"),
                        url('{{ asset('assets/images/testimonial-bg.webp') }}') type("image/webp"));

                background-size: cover;
                background-position: center;
            }

            /* Section Titles */
            .section-title {
                color: #fff;
                font-weight: 800;
                font-size: 24px;
            }

            .interview-highlight {
                display: flex;
                align-items: center;
                justify-content: center;
                gap: clamp(10px, 2vw, 22px);
                margin: 0 0 24px;
                text-align: left;
                line-height: 1;
                filter: brightness(1.15);
            }

            .interview-highlight-get {
                background: linear-gradient(90deg, #ffffff 0%, #FFE08A 50%, #EF9F1B 100%);
                -webkit-background-clip: text;
                background-clip: text;
                -webkit-text-fill-color: transparent;
                font-size: clamp(48px, 6vw, 76px);
                font-weight: 900;
                letter-spacing: -0.07em;
            }

            .interview-highlight-copy {
                display: flex;
                flex-direction: column;
                gap: 5px;
                color: #fff;
                font-size: clamp(15px, 1.65vw, 21px);
                font-weight: 800;
                letter-spacing: 0.015em;
                line-height: 1.08;
                text-transform: uppercase;
            }

            @media (max-width: 575.98px) {
                .interview-highlight {
                    gap: 12px;
                    margin-bottom: 18px;
                }

                .interview-highlight-get {
                    font-size: clamp(44px, 14vw, 64px);
                }

                .interview-highlight-copy {
                    font-size: clamp(14px, 4vw, 18px);
                }
            }
            .section-sub {
                color: #fff;
                font-size: 16px;
                font-weight: 600;
                margin-bottom: 10px;
            }

            /* STEP LINE DESIGN */
            .steps-wrapper {
                position: relative;
                padding-left: 35px;
            }

            .steps-wrapper::before {
                content: "";
                position: absolute;
                left: 12px;
                top: 10px;
                width: 3px;
                height: 85%;
                background: #ffffff60;
            }

            .step-item {
                position: relative;
                display: flex;
                margin-bottom: 10px;
            }

            .step-icon {
                width: 28px;
                height: 28px;
                border-radius: 50%;
                display: flex;
                align-items: center;
                justify-content: center;
                position: absolute;
                left: -35px;
                top: 3px;
                font-size: 12px;
                color: #fff;
            }

            .step-icon.blue {
                background: #007bff;
            }

            .step-icon.orange {
                background: #f29c12;
            }

            .step-icon.green {
                background: #28a745;
            }

            .step-content {
                background: #fff;
                padding: 5px 15px;
                border-radius: 6px;
                width: 100%;
            }

            .step-content h6 {
                font-weight: 700;
                font-size: 15px;
                margin-bottom: 5px;
            }

            .step-content small {
                display: block;
                font-size: 12px;
                color: #555;
            }

            /* BEYOND GRID */
            .beyond-grid {
                display: grid;
                grid-template-columns: repeat(2, 1fr);
                gap: 15px;
            }

            .beyond-box {
                background: #fff;
                padding: 15px;
                border-radius: 8px;
                text-align: center;
                display: flex;
                flex-direction: column;
                gap: 8px;
                font-size: 13px;
                font-weight: 600;
                color: #034BA5;
                transition: 0.3s;
            }

            .beyond-box i {
                font-size: 22px;
            }

            .beyond-box:hover {
                transform: translateY(-5px);
            }

            /* MOBILE RESPONSIVE */
            @media(max-width:991px) {

                .mySwiper {
                    margin: 40px 0;
                }

            }

            @media(max-width:768px) {

                /* Slider 1 per view */
                .swiper-slide {
                    width: 220px;
                }

                .beyond-grid {
                    grid-template-columns: 1fr;
                }

                .steps-wrapper::before {
                    height: 90%;
                }

            }

            .mySwiper {
                padding-top: 50px;
                padding-bottom: 50px;
            }

            .swiper-slide {
                width: 250px;
                transition: 0.4s;
            }

            .swiper-slide-active {
                transform: scale(1.15);
                z-index: 10;
            }

            .gif-container {
                width: 250px;
                height: 420px;
                border-radius: 15px;
                overflow: hidden;
                position: relative;
            }

            .gif-img {
                width: 100%;
                height: 100%;
                object-fit: cover;
            }

            .play-btn {
                position: absolute;
                top: 50%;
                left: 50%;
                transform: translate(-50%, -50%);
                background: #fff;
                width: 50px;
                height: 50px;
                border-radius: 50%;
                display: flex;
                align-items: center;
                justify-content: center;
                font-size: 20px;
            }

            .youtube-modal-box {
                background-color: #000;
                border-radius: 12px;
                overflow: hidden;
                width: 100%;
                max-width: 420px;
                margin: auto;
                position: relative;
            }

            .youtube-video-wrapper {
                position: relative;
                width: 100%;
                padding-top: 177.77%;
                background-color: #000;
            }

            .youtube-video-wrapper iframe {
                position: absolute;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                border: none;
            }

            .custom-youtube-dialog {
                max-width: 100%;
                width: auto;
                margin: auto;
            }

            .custom-close-btn {
                position: absolute;
                color: black !important;
                background-color: transparent !important;
                border: none !important;
                top: 10px;
                right: 10px;
                z-index: 10;
                filter: invert(1);
                opacity: 0.8;
                transition: 0.2s;
            }

            .custom-close-btn:hover .custom-close-btn:focus {
                color: black !important;
                opacity: 1;
            }

            @media (max-width: 576px) {
                .youtube-modal-box {
                    max-width: 90%;
                }
            }

            .custom-modal-dialog {
                max-width: 400px;
                width: 100%;
            }

            @media (max-width: 576px) {
                .custom-modal-dialog {
                    margin: 0 10px;
                }
            }

            /* Phone layout: stack the three parts cleanly and keep the video
               carousel inside the viewport instead of using its desktop size. */
            @media (max-width: 575.98px) {
                .custom-testimonial-section .bg-image-section {
                    background-image:
                        linear-gradient(155deg, rgba(26, 20, 71, .96), rgba(31, 38, 91, .94)),
                        image-set(url('{{ asset('assets/images/testimonial-bg.avif') }}') type("image/avif"),
                            url('{{ asset('assets/images/testimonial-bg.webp') }}') type("image/webp"));
                }

                .custom-testimonial-section .container {
                    padding-right: 16px;
                    padding-left: 16px;
                }

                .custom-testimonial-section .row.py-5 {
                    row-gap: 26px;
                    margin-right: 0;
                    margin-left: 0;
                    padding-top: 26px !important;
                    padding-bottom: 28px !important;
                }

                .custom-testimonial-section .row.py-5 > .col-lg-6 {
                    order: 1 !important;
                }

                .custom-testimonial-section .row.py-5 > .col-lg-3:first-child {
                    order: 2 !important;
                }

                .custom-testimonial-section .row.py-5 > .col-lg-3:last-child {
                    order: 3 !important;
                }

                .custom-testimonial-section .row.py-5 > [class*="col-"] {
                    width: 100%;
                    padding-right: 0;
                    padding-left: 0;
                    margin-top: 0 !important;
                    margin-bottom: 0 !important;
                }

                .custom-testimonial-section .section-title {
                    margin-bottom: 4px;
                    font-size: 22px;
                    line-height: 1.2;
                }

                .custom-testimonial-section .section-sub {
                    margin-bottom: 14px;
                    font-size: 13px;
                    line-height: 1.4;
                    color: rgba(255, 255, 255, .82);
                }

                .custom-testimonial-section .steps-wrapper {
                    padding-left: 27px;
                }

                .custom-testimonial-section .steps-wrapper::before {
                    left: 10px;
                    top: 12px;
                    bottom: 14px;
                    height: auto;
                }

                .custom-testimonial-section .step-item {
                    margin-bottom: 10px;
                }

                .custom-testimonial-section .step-icon {
                    left: -27px;
                    width: 24px;
                    height: 24px;
                    font-size: 10px;
                }

                .custom-testimonial-section .step-content {
                    padding: 10px 12px;
                    border: 1px solid rgba(255, 255, 255, .7);
                    border-radius: 10px;
                    box-shadow: 0 5px 16px rgba(10, 12, 40, .14);
                }

                .custom-testimonial-section .step-content h3 {
                    margin: 0 0 4px;
                    color: #19183b;
                    font-size: 14px;
                    line-height: 1.25;
                    font-weight: 750;
                }

                .custom-testimonial-section .step-content small {
                    font-size: 11px;
                    line-height: 1.45;
                }

                .custom-testimonial-section .interview-highlight {
                    justify-content: flex-start;
                    gap: 10px;
                    margin: 0 0 8px;
                }

                .custom-testimonial-section .interview-highlight-get {
                    font-size: clamp(42px, 13vw, 54px);
                }

                .custom-testimonial-section .interview-highlight-copy {
                    gap: 3px;
                    font-size: clamp(13px, 4vw, 16px);
                }

                .custom-testimonial-section .mySwiper {
                    width: 100%;
                    margin: 8px 0 0;
                    padding: 18px 0 24px;
                    overflow: hidden;
                }

                .custom-testimonial-section .swiper-slide {
                    width: min(74vw, 245px);
                    transform: scale(.96);
                }

                .custom-testimonial-section .swiper-slide-active {
                    transform: scale(1);
                }

                .custom-testimonial-section .gif-container {
                    width: 100%;
                    height: auto;
                    aspect-ratio: 9 / 14;
                    max-height: 370px;
                    border: 1px solid rgba(255, 255, 255, .48);
                    border-radius: 14px;
                    box-shadow: 0 12px 30px rgba(7, 8, 35, .28);
                }

                .custom-testimonial-section .play-btn {
                    width: 46px;
                    height: 46px;
                    color: #1a1447;
                    box-shadow: 0 5px 18px rgba(0, 0, 0, .2);
                }

                .custom-testimonial-section .beyond-grid {
                    grid-template-columns: repeat(2, minmax(0, 1fr));
                    gap: 9px;
                }

                .custom-testimonial-section .beyond-box {
                    min-height: 76px;
                    align-items: center;
                    justify-content: center;
                    gap: 5px;
                    padding: 10px 7px;
                    border: 1px solid rgba(255, 255, 255, .65);
                    border-radius: 11px;
                    box-shadow: 0 5px 16px rgba(10, 12, 40, .13);
                    font-size: 11px;
                    line-height: 1.25;
                }

                .custom-testimonial-section .beyond-box i {
                    font-size: 19px;
                }
            }
        </style>
        <script>
            window.addEventListener('load', function () {
                const swiper = new Swiper(".mySwiper", {
                    effect: "coverflow",
                    grabCursor: true,
                    centeredSlides: true,
                    loop: true,
                    breakpoints: {
                        0: {
                            slidesPerView: 1
                        },
                        768: {
                            slidesPerView: 2
                        },
                        992: {
                            slidesPerView: 3
                        }
                    },
                    coverflowEffect: {
                        rotate: 0,
                        stretch: 0,
                        depth: 250,
                        modifier: 1,
                        slideShadows: false,
                    },
                    autoplay: {
                        delay: 3000,
                        disableOnInteraction: false
                    }
                });
                // Loop mode clones slides, so re-scan for the cloned <video>
                // elements that did not exist when the observer first ran.
                if (typeof observeDeferredMedia === 'function') {
                    observeDeferredMedia();
                }

                const cards = document.querySelectorAll('.gif-wrapper');
                const player = document.getElementById('youtubePlayer');
                const modal = document.getElementById('youtubeModal');

                cards.forEach(card => {
                    card.addEventListener('click', function() {
                        player.src = this.getAttribute('data-youtube') +
                            '?autoplay=1&modestbranding=1&rel=0';
                    });
                });

                modal.addEventListener('hidden.bs.modal', function() {
                    player.src = '';
                });

            });
        </script>
    @endif
    {{-- <section class="about-area style-one">
        <div class="container">
            <div class="row">
                <div class="col-xl-6 col-lg-12">
                    <div class="about-thumb-wrapper">
                        <div class="about-thumb">
                            <picture>
                                <source
                                    media="(max-width: 767px)"
                                    srcset="{{ asset('assets/images/home-one/about-thumb1-mobile.webp') }}">
                                <img
                                    loading="lazy"
                                    src="{{ asset('assets/images/home-one/about-thumb1.webp') }}"
                                    alt="digicrome thumb"
                                    title="digicrome thumb"
                                    width="600"
                                    height="400"
                                    style="width:100%;height:auto;">
                            </picture>
                        </div>
                        <div class="about-thumb-shape2 rotateme">
                            <img loading="lazy"src="{{ asset('assets/images/home-one/about-shape2.webp') }}"
                                alt="diicrome shape" title="digicrome shapr">
                        </div>
                        <div class="about-thumb-shape3">
                            <img loading="lazy"src="{{ asset('assets/images/home-one/about-shape3.webp') }}"
                                alt="digicrome shape" title="diicrome shape">
                        </div>
                    </div>
                </div>
                <div class="col-xl-6 col-lg-12">
                    <div class="about_content">
                        <div class="section-sub-title">
                            <h2>ABOUT US</h2>
                        </div>
                        <div class="section_title">
                            <h3 class="heading-like-h1">Who Are We</h3>
                        </div>
                        <div class="section-title-desc">
                            <p>We are a globally reputed online educational academy. We skill up students and professionals
                                with must-have IT and Business skills. Through expert-led, certification-backed training, we
                                bridge the gap between learning and industry demands.</p>
                        </div>
                        <div class="row">
                            <div class="col-lg-6">
                                <div class="about-item-list">
                                    <span><img loading="lazy"src="{{ asset('assets/images/home-one/about-icon.webp') }}"
                                            alt="digicrome icon" title="digicrome icon">Globally Recognized
                                        Certifications</span>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="about-item-list">
                                    <span><img loading="lazy"src="{{ asset('assets/images/home-one/about-icon.webp') }}"
                                            alt="digicrome icon" title="digicrome icon">Industry-Approved
                                        Curriculum</span>
                                </div>
                            </div>
                        </div>
                        <div class="row about-border">
                            <div class="col-lg-6">
                                <div class="about-item-box">
                                    <div class="about-item-count">
                                        <h3 class="counter">30</h3>
                                        <span>+</span>
                                    </div>
                                    <div class="about-item-desc">
                                        <p>Expert Trainers with Industry Experience</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="about-item-box two">
                                    <div class="about-iteam-count">
                                        <h3 class="counter">20</h3
                                        <span>k+</span>
                                    </div>
                                    <div class="about-item-desc last">
                                        <p>Students from Across the Globe </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="about-btn">
                            <a href="{{ route('about') }}">more about<i class="flaticon flaticon-right-arrow"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section> --}}
    @if ($userCountry === 'India')
        <style>
            /* One logo shows per slide on phones, so cap its size and centre it. */
            @media (max-width: 767.98px) {
                .brand-area.style-one.association-area { padding: 44px 0; }
                .association-area .brand-list { margin-top: 20px; }
                .association-area .brand-thumb { display: flex; align-items: center; justify-content: center; height: 180px; }
                .association-area .brand-thumb img { width: 180px !important; max-width: 100%; height: 180px; object-fit: contain; }
            }
        </style>
        <div class="brand-area style-one association-area">
            <div class="container">
                <div class="row">
                    <div class="col-lg-5">
                        <div class="section_title">
                            <h2 class="heading-like-h1">In Association With:</h2>
                        </div>
                        <div class="section-sub-title">
                            <h6 style="text-transform: capitalize; position: static; line-height: 30px; padding: 0px;">
                                Government-affiliated program that shapes the learner’s future and approach towards industry-readiness!</h6 style=" line-height: 30px;">
                        </div>
                    </div>
                    <div class="col-lg-7">
                        <div class="brand-list owl-carousel">
                            @foreach ($associationLogos as $logo)
                                <div class="col-lg-12">
                                    <div class="single-brand-box">
                                        <div class="brand-thumb">
                                            <img loading="lazy"src="{{ asset('storage/' . $logo->image) }}"
                                                alt="digicrome brand" title="digicrome brand">
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
                <div class="brand-arrow-shape">
                    {{-- <img loading="lazy"src="{{ asset('assets/images/home-one/brand-arrow.webp') }}" alt="digicrome arrow"
                        title="digicrome arrow"> --}}
                </div>
                {{-- <div class="brand-star-shape">
                    <img loading="lazy"src="{{ asset('assets/images/home-one/brand-star.webp') }}" alt="digicrome star"
                        title="digicrome star">
                </div> --}}
            </div>
        </div>
    @endif
    <x-awards-showcase :awords="$awords" />
    <div class="brand-area style-one mt-4">
        <div class="container">
            <div class="row">
                <div class="col-lg-7 mt-4">
                    <div class="brand-list owl-carousel">
                        @foreach ($certificate as $logo)
                            <div class="col-lg-12">
                                <div class="single-brand-box">
                                    <div class="brand-thumb">
                                        <img loading="lazy"src="{{ asset('storage/' . $logo->image) }}" alt="brand-thumb"
                                            title="brand-thumb">
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
                <div class="col-lg-5">
                    <div class="section_title">
                        <h2 class="heading-like-h1 text-capitalize">Our Certification Partners</h2>
                    </div>
                    <p class="mb-4">
                        Empowering learners through globally recognized certifications with industry-leading organizations.
                    </p>
                    <ul class="list-unstyled">
                        <li class="d-flex align-items-start mb-2">
                            <i class="bi bi-trophy-fill text-warning me-2 mt-1"></i>
                            <span><b> Trusted Collaboration: </b> We work with top-tier certification bodies to ensure every
                                course meets international standards.</span>
                        </li>
                        <li class="d-flex align-items-start">
                            <i class="bi bi-trophy-fill text-warning me-2 mt-1"></i>
                            <span><b>Career-Boosting Credentials: </b> Earn certifications that enhance your professional
                                profile and open doors to global opportunities.
                            </span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    {{-- @include('components.certification_partners_compact', ['certificate'=>$certificate]) --}}
    @include('components.course-partial')
    {{-- <div class="why-choose-area style-one" style="background: rgb(240 251 255)">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-7">
                    <div class="choose-content">
                        <div class="section-sub-title">
                            <h2>why choose us?</h2>
                        </div>
                        <div class="section_title">
                            <h3 class="heading-like-h1">We Bring You Closer To<br>A Successful Career</h3>
                        </div>
                        <div class="section-title-desc">
                            <p>Get that Ideal career with better pay—even without an IT degree. Whatever your background, we
                                support you from basic to advanced. As one of the best Data Science institutes in India, and
                                the top Data science institute in Metropolitan cities, we make career shifts smooth. Quickly
                                apply and work for your success.</p>
                        </div>
                        <div class="choose-item-menu">
                            <ul>
                                <li><img loading="lazy"src="{{ asset('assets/images/home-one/choose-icon1.webp') }}"
                                        alt="choose-item-menu" title="choose-item-menu">Weekend
                                    Live Sessions
                                </li>
                                <li><img loading="lazy"src="{{ asset('assets/images/home-one/choose-icon2.webp') }}"
                                        alt="choose-item-menu" title="choose-item-menu">Select a
                                    convenient batch time
                                </li>
                                <li><img loading="lazy"src="{{ asset('assets/images/home-one/choose-icon3.webp') }}"
                                        alt="choose-item-menu" title="choose-item-menu">Get
                                    Placement Aid
                                </li>
                                <li><img loading="lazy"src="{{ asset('assets/images/home-one/choose-icon4.webp') }}"
                                        alt="choose-item-menu" title="choose-item-menu">Get a
                                    Salary Hike
                                </li>
                            </ul>
                        </div>
                        <p class="choose-suport-des"><img
                                loading="lazy"src="{{ asset('assets/images/home-one/top-star.webp') }}" alt="top-star"
                                title="top-star">24/7 Mentor Support Available </p>
                        <div class="choose-btn">
                            <a href="javascript:void(0);" onclick="openModal()">GET STARTED<i
                                    class="flaticon flaticon-right-arrow"></i></a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-5">
                    <div class="choose-thumb">
                        <img loading="lazy"src="{{ asset('assets/images/home-one/choose-thumb1.webp') }}"
                            alt="choose-thumb" title="choose-thumb">
                        <div class="choose-skill-box">
                            <div class="choose-skill-icon">
                                <img loading="lazy"src="{{ asset('assets/images/home-one/choose-rat-icon.webp') }}"
                                    alt="choose-skill-icon" title="choose-skill-icon">
                            </div>
                            <div class="choose-skill-content">
                                <h3 class="counter">10</h3>
                                <span>+</span>
                                <p>Years of Experiences</p>
                            </div>
                        </div>
                        <div class="choose-shape-dot">
                            <img loading="lazy"src="{{ asset('assets/images/home-one/choose-dot.webp') }}"
                                alt="shape-dot" title="shape-dot">
                        </div>
                        <div class="choose-shape-star">
                            <img loading="lazy"src="{{ asset('assets/images/home-one/choose-star.webp') }}"
                                alt="shape-star" title="shape-star">
                        </div>
                    </div>
                </div>
            </div>
            <div class="choose-shape1">
                <img loading="lazy"src="{{ asset('assets/images/home-one/choose-shape1.webp') }}" alt="shape1"
                    title="shape1">
            </div>
        </div>
    </div> --}}
    @include('components.linkedinreview',['feedbacks'=>$feedbacks])
    @include('components.testimonial-partial', ['testimonials' => $testimonials])
    {{-- <div class="testimonial-area style-two mt-4">
        <div class="container">
            <div class="row">
                <div class="col-lg-4">
                    <div class="section-sub-title two">
                        <h2 style="font-size: 16px; line-height: 30px; color: var(--primary-color); border-radius: 18px; background-color: rgb(30 194 142 / 10%); padding: 3px 16px; margin-bottom: 25px;"><img loading="lazy"src="{{ asset('assets/images/home-two/subtitle-icon.webp') }}"
                                alt="subtitle-icon" title="subtitle-icon">TESTIMONIALS</h2>
                    </div>
                    <div class="section_title two">
                        <h3 class="heading-like-h1">What Students Say About
                            Digicrome</h3>
                    </div>
                    <div class="section-title-desc two">
                        <p>Students love the hands-on learning, expert mentors, and real-world projects that make the
                            Digicrome experience truly exceptional.</p>
                    </div>
                    <div class="testi-mentor-btn">
                        <a href="javascript:void(0);" onclick="openModal()">GET STARTED<i
                                class="flaticon flaticon-right-arrow"></i></a>
                    </div>
                </div>
                <div class="col-lg-8">
                    <div class="row">
                        <div class="testi-list2 owl-carousel">
                            @foreach ($testimonials as $testimonial)
                                <div class="col-lg-12">
                                    <div class="single-testi-box">
                                        <div class="testi-quote"
                                            style="font-size:18px; font-weight:600; color:#f29c12; margin:10px 0;">
                                            {{ $testimonial->tagline }}
                                        </div>
                                        <div class="testi-desc">
                                            <p>“{{ $testimonial->review }}</p>
                                        </div>
                                        <div class="testi-ratting"
                                            style="display:flex; list-style:none; padding:0; margin:0;">
                                            @for ($i = 1; $i <= 5; $i++)
                                                @if ($i <= floor($testimonial->rating))
                                                    <li style="color:gold; margin-right:2px; text-shadow: 0 0 5px gold;">
                                                        <i class="fa-solid fa-star"></i>
                                                    </li>
                                                @elseif ($i == ceil($testimonial->rating) && $testimonial->rating != floor($testimonial->rating))
                                                    <li style="color:gold; margin-right:2px; text-shadow: 0 0 5px gold;">
                                                        <i class="fa-solid fa-star-half-stroke fa-fw"></i>
                                                    </li>
                                                @else
                                                    <li style="color:gold; margin-right:2px; text-shadow: 0 0 5px gold;">
                                                        <i class="fa-regular fa-star"></i>
                                                    </li>
                                                @endif
                                            @endfor
                                        </div>

                                    </div>
                                    <div class="testi-autor-box">
                                        <div class="testi-autor">
                                            <img loading="lazy"src="{{ asset('storage/' . $testimonial->image) }}"
                                                alt="testi-autor"
                                                style="width:80px; height:80px; border-radius:50%; object-fit:cover; border:2px solid #f29c12;">
                                        </div>

                                        <div class="testi-autor-content">
                                            <h5 class="autor-title">{{ $testimonial->name }}</h5>
                                            <p class="autor-desi">{{ $testimonial->profession }}</p>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div> --}}
    <x-mentor-popup :mentors="$mentors" />
    {{-- <div class="testimonial-area style-inner">
        <div class="container">
            <div class="row section-title-space">
                <div class="col-xl-4 col-lg-12">
                    <div class="section-sub-title three">
                        <h2 style="color:var(--primary-color);"><img loading="lazy"src="{{ asset('assets/images/inner-img/sub-title2.webp') }}"
                                alt="sub-title2" title="sub-title2">Success Stories
                        </h2>
                    </div>
                    <div class="section_title">
                        <h3 class="heading-like-h1">All Real Experiences
                            From Our Dedicated Learners
                        </h3>
                    </div>
                    <div class="testi-review-box">
                        <div class="review-image">
                            <img loading="lazy"src="{{ asset('assets/images/home-three/course-instructor.webp') }}"
                                alt="course-instructor" title="course-instructor">
                        </div>
                        <div class="testi-review-content">
                            <h3 class="counter">250</h3>
                            <span>+</span>
                            <p>Reviews</p>
                        </div>
                    </div>
                </div>
                <div class="col-xl-8 col-lg-12">
                    <div class="row">
                        <div class="testi-list-inner owl-carousel">
                            @foreach ($studentStories as $story)
                                <div class="col-lg-12">
                                    <div class="testi-box">
                                        <div class="single-testi-box">
                                            <div class="testi-quote">
                                                <img loading="lazy"src="{{ asset('assets/images/home-three/testi-quote.webp') }}"
                                                    alt="testi-quote" title="testi-quote">
                                            </div>

                                            <div class="testi-desc">
                                                <p>{!! $story->stoire !!}</p>
                                            </div>

                                            <div class="testi-autor-box">
                                                <div class="testi-autor">
                                                    <img loading="lazy"src="{{ asset('storage/' . $story->image) }}"
                                                        alt="testi-author" title="testi-author"
                                                        class="rounded-circle img-fluid"
                                                        style="width: 70px; height: 70px; ">
                                                </div>
                                                <div class="testi-autor-content">
                                                    <h5 class="autor-title">{{ $story->studentname }}</h5>
                                                    <p class="autor-desi">{{ $story->position }} at
                                                        {{ $story->companyname }}
                                                    </p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div> --}}
    @include('components.success-story-partial', ['studentStories' => $studentStories])
    @include('components.trusted-learners')
    {{-- @include('components.program-channels') --}}
    @include('components.audience-cta')
    <div class="why-choose-area style-one" style="background: rgb(240 251 255)">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-7">
                    <div class="choose-content">
                        <div class="section-sub-title">
                            <h2 style="font-size:14px;">Explore Career Opportunities in the most future-oriented sector</h2>
                        </div>
                        <div class="section_title">
                            <h3>Build Skills. Grab Opportunities.</h3>
                        </div>
                        <div class="section-title-desc">
                            <p>Become a professional at what you learn. Start from scratch and make your way to a career
                                full of growth, opportunities, and success. Begin today and build your future right.
                            </p>
                        </div>
                        <div class="choose-item-menu">
                            <ul>
                                <li><img loading="lazy"src="{{ asset('assets/images/home-one/choose-icon1.webp') }}"
                                        alt="choose-icon1" title="choose-icon1">450 +
                                    Global Companies</li>
                                <li><img loading="lazy"src="{{ asset('assets/images/home-one/choose-icon2.webp') }}"
                                        alt="choose-icon2" title="choose-icon2">20,000+ Career Transitions</li>
                                <li><img loading="lazy"src="{{ asset('assets/images/home-one/choose-icon3.webp') }}"
                                        alt="choose-icon3" title="choose-icon3">1:1 Expert Mentorship</li>
                                <li><img loading="lazy"src="{{ asset('assets/images/home-one/choose-icon4.webp') }}"
                                        alt="choose-icon4" title="choose-icon4">120 %
                                    Average Hike</li>
                            </ul>
                        </div>
                        <p class="choose-suport-des"><img
                                loading="lazy"src="{{ asset('assets/images/home-one/top-star.webp') }}" alt="top-star"
                                title="top-star">Don't Stay Stuck, Expand Your Potential Today
                        </p>
                        <div class="choose-btn">
                            <a href="javascript:void(0);" onclick="openModal()">GET STARTED<i
                                    class="flaticon flaticon-right-arrow"></i></a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-5">
                    <div class="choose-thumb">
                        <img loading="lazy"src="{{ asset('assets/images/home-one/roles.webp') }}" alt="roles"
                            title="roles">

                        <div class="choose-shape-dot">
                        </div>
                        <div class="choose-shape-star">
                        </div>
                    </div>
                </div>
            </div>
            <div class="choose-shape1">
            </div>
            <div class="choose-shape2">
            </div>
        </div>
    </div>
    <div class="blog-area style-one">
        <div class="container">
            <div class="row align-items-center section-title-space">
                <div class="col-lg-6">
                    <div class="section-sub-title">
                        <h2>LATEST BLOGS</h2>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="section_title">
                        <h3 class="heading-like-h1 text-capitalize">Read out our latest updates</br>
                            from digicrome</h3>
                    </div>
                </div>
            </div>
        </div>
        <div class="container">
            <div class="row">
                <div class="row">
                    @foreach ($blogs->take(3) as $blog)
                        <div class="col-xl-4 col-lg-12 col-md-4">
                            <div class="single-blog-box box-1">
                                <div class="single-blog-thumb">
                                    <img loading="lazy"src="{{ asset('storage/' . $blog->blog_image) }}"
                                        alt="single-blog-thumb" title="single-blog-thumb" class="img-fluid">
                                    <div class="blog-meta-top">
                                        <span>{{ \Carbon\Carbon::parse($blog->created_at)->format('d M') }}</span>
                                    </div>
                                </div>
                                <div class="blog-content">
                                    <div class="blog-author">
                                        <h4 style="display: flex; align-items: center; gap: 10px;">
                                            @if ($blog->author_image)
                                                <img loading="lazy"src="{{ asset('storage/' . $blog->author_image) }}"
                                                    alt="author-img" title="author-img"
                                                    style="width: 40px; height: 40px; border-radius: 50%; object-fit: cover; background: white;">
                                            @endif
                                            {{ $blog->author_name }}
                                        </h4>
                                    </div>

                                    <div class="blog-title">
                                        <h3>
                                            <a href="{{ route('blog.details', $blog->slug) }}">
                                                {{ Str::words($blog->heading, 7, '...') }}
                                            </a>
                                        </h3>
                                    </div>
                                    <div class="blog-btn">
                                        <a href="{{ route('blog.details', $blog->slug) }}">
                                            Continue Reading
                                            <img loading="lazy"src="{{ asset('assets/images/home-one/blog-icon1.webp') }}"
                                                alt="blog-icon1" title="blog-icon1">
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
    <section class="company-form contactpage-form" style="padding-top:10px;">
        <div class="container-fluid" style="color: white; padding-left: 50px; padding-right: 50px;">
            <h2 class="text-center mb-2" style="font-size: 2rem;">
                Meet <span style="color: #f29c12;">Our Team</span>
            </h2>
        </div>

        <div class="galary owl-carousel ">
            @foreach ($gallery as $photo)
                <div class="item">
                    <div class="gal-im animate animate__animated animate__slower" data-ani="animate__flipInX">
                        <img loading="lazy"src="{{ asset('storage/' . $photo->image) }}" class="gal-siz-1"
                            alt="digicrome_image" title="digicrome_image" loading="lazy">
                        <div class="txt">
                            <span>Digicrome</span>
                            <h4>{{ $photo->name }}</h4>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </section>
@endsection
