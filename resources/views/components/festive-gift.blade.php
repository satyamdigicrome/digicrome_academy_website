{{--
    FESTIVE GIFT — a floating gift box at the bottom centre of every page that
    uses layouts/app.
    Clicking it blurs the page and sends up Santa's hot-air balloon, pulling the
    festive banner behind it on ropes. The banner stops at the centre for a
    second while the balloon flies on, then the show closes by itself (or as soon
    as the banner is clicked) and the enquiry form opens, tagged with the gift's
    own lead source. Closing the show early does not open the form.

    Shown only while the live phase in config/festive.php has a 'gift' block. It
    reuses that phase's 'banner' artwork (desktop / mobile), so changing the
    homepage banner changes this one too.
--}}
@php
    $festive = \App\Support\FestiveSeason::current();
    $gift = $festive['gift'] ?? null;
    $banner = $festive['banner'] ?? null;

    // Nearly every page already carries the enquiry form (#formModal), either
    // from the layout or its own content; add one only where there is none.
    $hasForm = request()->is('/', 'home-2', 'success-stories')
        || str_contains($__env->yieldContent('content'), 'id="formModal"');
@endphp

@if ($gift && $banner)
    @unless ($hasForm)
        @include('components.lead-form-popup')
    @endunless

    <button type="button" class="fest-gift" data-fest-gift aria-haspopup="dialog">
        <svg class="fest-gift__box" viewBox="0 0 64 64" aria-hidden="true">
            <path d="M10 27l22 6v27l-20-6z" fill="#e0294f" />
            <path d="M54 27l-22 6v27l20-6z" fill="#b81c40" />
            <path d="M17 29l6 1.6v26.7l-5.4-1.6z" fill="#ffc83d" />
            <path d="M47 29l-6 1.6v26.7l5.4-1.6z" fill="#eda91f" />
            <g fill="#ffd9e2">
                <circle cx="13.6" cy="36" r="1.1" /><circle cx="14.6" cy="47" r="1.1" />
                <circle cx="27.5" cy="39" r="1.1" /><circle cx="27.5" cy="50" r="1.1" />
                <circle cx="36.5" cy="39" r="1.1" /><circle cx="36.5" cy="50" r="1.1" />
                <circle cx="50.4" cy="36" r="1.1" /><circle cx="49.4" cy="47" r="1.1" />
            </g>
            <path d="M32 13l25 7-25 7-25-7z" fill="#ff5c7c" />
            <path d="M7 20l25 7v7.5L7 27.5z" fill="#ee365c" />
            <path d="M57 20l-25 7v7.5l25-7z" fill="#cb2348" />
            <path d="M16.5 17.3L41.6 24.3 47.5 22.7 22.3 15.7z" fill="#ffd75e" />
            <path d="M47.5 17.3L22.4 24.3 16.5 22.7 41.7 15.7z" fill="#ffc83d" />
            <path d="M16.5 22.7l5.9 1.6v7.5l-5.9-1.6z" fill="#ffc83d" />
            <path d="M47.5 22.7l-5.9 1.6v7.5l5.9-1.6z" fill="#eda91f" />
            <path d="M32 19C25 19 17 15 19 9.5 21 4.5 30 10 32 19z" fill="#ffc83d" />
            <path d="M32 19C39 19 47 15 45 9.5 43 4.5 34 10 32 19z" fill="#ffb320" />
            <path d="M31 17C27 16 22 13.5 23 11 24 9 29 12.5 31 17zM33 17C37 16 42 13.5 41 11 40 9 35 12.5 33 17z" fill="#d98d0c" />
            <circle cx="32" cy="18.5" r="3.2" fill="#ffdf7e" />
        </svg>
        {{-- The offer, curved inside the circle's edge; the bar replaces it on hover --}}
        <svg class="fest-gift__arc" viewBox="-42 -42 84 84" aria-hidden="true">
            <path id="festGiftArc" d="M-25.4 17.8A31 31 0 1 1 25.4 17.8" fill="none" />
            <text text-anchor="middle" textLength="130" lengthAdjust="spacingAndGlyphs"><textPath href="#festGiftArc" startOffset="50%" textLength="130" lengthAdjust="spacingAndGlyphs">{{ \Illuminate\Support\Str::upper($gift['label']) }}</textPath></text>
        </svg>
        <span class="fest-gift__label">{{ $gift['label'] }}</span>
    </button>

    <dialog class="fest-show" data-fest-show aria-label="{{ $festive['eyebrow'] }}">
        <div class="fest-show__stage" data-fest-stage>
            <div class="fest-show__cargo" data-fest-cargo>
                <svg class="fest-show__balloon" viewBox="0 0 300 500" aria-hidden="true">
                    <defs>
                        <path id="festBalloonLeft" d="M0 5C-85 5-140 65-140 140-140 215-65 250-32 305H0z" />
                        <path id="festBalloonRight" d="M0 5C85 5 140 65 140 140 140 215 65 250 32 305H0z" />
                        <clipPath id="festBalloonClip">
                            <path d="M0 5C-85 5-140 65-140 140-140 215-65 250-32 305H32C65 250 140 215 140 140 140 65 85 5 0 5z" />
                        </clipPath>
                    </defs>
                    <g transform="translate(150)">
                        {{-- Tow ropes down to the banner --}}
                        <path d="M-21 436L-105 500M21 436L105 500" stroke="#8a6238" stroke-width="3" fill="none" />

                        {{-- Ropes --}}
                        <path d="M-30 303L-22 392M-12 303L-14 392M12 303L14 392M30 303L22 392" stroke="#5f6368" stroke-width="2" fill="none" />

                        {{-- Striped envelope: the same half-shape, narrower each time --}}
                        <use href="#festBalloonLeft" fill="#c8372f" />
                        <use href="#festBalloonRight" fill="#fff" />
                        <use href="#festBalloonLeft" fill="#fff" transform="scale(.77 1)" />
                        <use href="#festBalloonRight" fill="#c8372f" transform="scale(.77 1)" />
                        <use href="#festBalloonLeft" fill="#c8372f" transform="scale(.41 1)" />
                        <use href="#festBalloonRight" fill="#fff" transform="scale(.41 1)" />
                        <path clip-path="url(#festBalloonClip)" d="M-110 255C10 262 118 190 124 60L160 60V320H-110z" opacity=".13" />

                        {{-- Santa --}}
                        <g class="fest-show__wave">
                            <path d="M-17 377L-27 356" stroke="#ea4335" stroke-width="10" stroke-linecap="round" />
                            <path d="M-31.5 353.5L-23 349.5" stroke="#fff" stroke-width="6" stroke-linecap="round" />
                            <circle cx="-29" cy="343" r="6" fill="#fdd663" />
                        </g>
                        <circle cx="23" cy="376" r="13" fill="#8d5f36" />
                        <path d="M-19 396V378C-19 366 19 366 19 378V396z" fill="#ea4335" />
                        <path d="M17 375L22 384" stroke="#d93025" stroke-width="10" stroke-linecap="round" />
                        <circle cx="19" cy="373" r="5.5" fill="#fdd663" />
                        <rect x="-12" y="341" width="24" height="20" rx="8" fill="#fbc9ae" />
                        <path d="M-14 353C-9 356-5 354 0 353 5 354 9 356 14 353 17 368 8 378 0 378-8 378-17 368-14 353z" fill="#fff" />
                        <ellipse cx="0" cy="361" rx="2.8" ry="2" fill="#b3261e" />
                        <circle cx="0" cy="353" r="2.8" fill="#f0967c" />
                        <circle cx="-5.5" cy="349" r="1.5" fill="#3c2415" /><circle cx="5.5" cy="349" r="1.5" fill="#3c2415" />
                        <path d="M-13 342C-12 326 4 324 13 342z" fill="#ea4335" />
                        <path d="M-10 334C-9 326-14 325-17 329" stroke="#ea4335" stroke-width="5" fill="none" stroke-linecap="round" />
                        <circle cx="-17.5" cy="331" r="4" fill="#fff" />
                        <rect x="-15" y="338.5" width="30" height="7" rx="3.5" fill="#fff" />

                        {{-- Basket --}}
                        <path d="M-29 390H29L23 441H-23z" fill="#bd8f6a" />
                        <rect x="-31" y="387" width="62" height="7" rx="2" fill="#a87a55" />
                        <path d="M-28 399Q-14 413 0 401 14 413 28 399" stroke="#5f4630" stroke-width="2" fill="none" />
                        <g fill="#d93025">
                            <circle cx="-28" cy="406" r="4.5" /><circle cx="0" cy="408" r="4.5" /><circle cx="28" cy="406" r="4.5" />
                            <path d="M-28 401l-6-4v6zM-28 401l6-4v6zM0 402l-6-4v6zM0 402l6-4v6zM28 401l-6-4v6zM28 401l6-4v6z" />
                        </g>
                    </g>
                </svg>

                <button type="button" class="fest-show__banner" data-fest-show-banner="{{ $gift['lead_source'] }}">
                    <picture>
                        <source media="(min-width: 768px)" srcset="{{ asset($banner['desktop']['src']) }}"
                            width="{{ $banner['desktop']['width'] }}" height="{{ $banner['desktop']['height'] }}">
                        <img src="{{ asset($banner['mobile']['src']) }}" width="{{ $banner['mobile']['width'] }}"
                            height="{{ $banner['mobile']['height'] }}" alt="{{ $banner['alt'] }}" loading="lazy">
                    </picture>
                </button>
            </div>
        </div>

        <button type="button" class="fest-show__close" data-fest-show-close aria-label="Close" autofocus>
            <svg viewBox="0 0 24 24" width="22" height="22" aria-hidden="true">
                <path d="M5 5l14 14M19 5L5 19" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" />
            </svg>
        </button>
    </dialog>

    <style>
        /* ---------- Floating gift: a green circle that opens into a bar ---------- */
        .fest-gift {
            --gift-size: 80px;
            position: fixed;
            left: 0;
            right: 0;
            bottom: 72px; /* clears the "Reach us instantly" bar */
            z-index: 1001; /* over the contact bar and snow, under the form popup */
            display: flex;
            align-items: center;
            width: fit-content;
            height: var(--gift-size);
            margin: 0 auto;
            padding: 0;
            border: 0;
            border-radius: 999px;
            background: none;
            cursor: pointer;
            animation: festGiftIn .6s cubic-bezier(.3, 1.6, .5, 1) .6s both;
        }

        /* The visible green shape. On hover it slims down into the bar while the
           button itself keeps its full height, so the pointer never falls off
           the edge and makes it flicker. */
        .fest-gift::before {
            content: "";
            position: absolute;
            inset: 0;
            z-index: -1;
            border-radius: 999px;
            background: #81c995;
            box-shadow: 0 4px 14px rgba(0, 0, 0, .28);
            transition: inset .3s ease, background .3s ease;
        }

        .fest-gift__box {
            flex: none;
            width: calc(var(--gift-size) * .6);
            height: calc(var(--gift-size) * .6);
            margin: 0 calc(var(--gift-size) * .2);
            translate: 0 5%; /* leaves room for the curved text */
            transition: translate .3s ease, scale .3s ease, margin .3s ease;
            transform-origin: 50% 50%;
            animation: festGiftWiggle 4s ease-in-out 2s infinite;
        }

        /* Lies entirely within the circle, so the button is one hover target */
        .fest-gift__arc {
            position: absolute;
            top: 0;
            left: 0;
            width: var(--gift-size);
            height: var(--gift-size);
            max-width: none;
            pointer-events: none;
            transition: opacity .2s ease;
        }

        .fest-gift__arc text {
            fill: #1a1447;
            font: 800 10.5px/1 Arial, Helvetica, sans-serif;
        }

        .fest-gift__label {
            max-width: 0;
            overflow: hidden;
            opacity: 0;
            color: #1a1447;
            font-size: 16px;
            font-weight: 700;
            line-height: 1.2;
            white-space: nowrap;
            transition: max-width .45s ease, padding .45s ease, opacity .3s ease;
        }

        .fest-gift:focus-visible .fest-gift__label {
            max-width: 260px;
            padding-right: 22px;
            opacity: 1;
        }

        .fest-gift:focus-visible .fest-gift__arc { opacity: 0; }
        .fest-gift:focus-visible .fest-gift__box { translate: none; scale: .72; margin: 0 2px 0 8px; }
        .fest-gift:focus-visible::before { inset: 15px 0; }

        /* Mouse only: a tap would leave the bar stuck open on touch screens */
        @media (hover: hover) {
            .fest-gift:hover .fest-gift__label {
                max-width: 260px;
                padding-right: 22px;
                opacity: 1;
            }

            .fest-gift:hover .fest-gift__arc { opacity: 0; }
            .fest-gift:hover .fest-gift__box { translate: none; scale: .72; margin: 0 2px 0 8px; }
            .fest-gift:hover::before { inset: 15px 0; }
        }

        .fest-gift:hover::before { background: #93d6a5; }

        .fest-gift:focus-visible {
            outline: 3px solid #1a1447;
            outline-offset: 3px;
        }

        .fest-gift.is-away { visibility: hidden; }

        /* ---------- Full-screen show ---------- */
        .fest-show {
            --balloon-w: min(80vw, 72vh);
            --balloon-h: calc(var(--balloon-w) * 500 / 300);
            position: fixed;
            inset: 0;
            width: 100%;
            height: 100%;
            max-width: none;
            max-height: none;
            margin: 0;
            padding: 0;
            border: 0;
            overflow: hidden;
            overflow: clip; /* never scrolls, even when the banner takes focus off-screen */
            background: transparent;
        }

        .fest-show::backdrop { background: transparent; }

        /* Frosted layer over the page: fades in as the balloon sets off */
        .fest-show::before {
            content: "";
            position: absolute;
            inset: 0;
            background: rgba(18, 13, 58, .38);
            -webkit-backdrop-filter: blur(9px);
            backdrop-filter: blur(9px);
            animation: festShowFade 1.2s ease both;
        }

        .fest-show__stage {
            position: absolute;
            inset: 0;
            display: grid;
            place-items: center;
        }

        /* The banner with the balloon roped to its top edge: moving this one
           element up pulls both together. */
        .fest-show__cargo {
            position: relative;
            will-change: transform;
            transform: translateY(calc(50vh + 50% + var(--balloon-h))); /* waits below the screen */
        }

        .fest-show.is-flying .fest-show__cargo {
            animation: festShowRise 5s cubic-bezier(.4, .25, .7, .95) both;
        }

        .fest-show__balloon {
            position: absolute;
            bottom: calc(100% - 8px); /* rope ends tuck behind the banner */
            left: 50%;
            width: var(--balloon-w);
            height: var(--balloon-h);
            max-width: none;
            margin-left: calc(var(--balloon-w) / -2);
            pointer-events: none;
            transform-origin: 50% 100%;
            animation: festShowSway 2.6s ease-in-out infinite alternate;
        }

        /* Banner delivered: the balloon lets go and flies off the top */
        .fest-show.is-revealed .fest-show__balloon {
            translate: 0 -65vh;
            visibility: hidden;
            transition: translate .9s cubic-bezier(.5, 0, .8, .6), visibility 0s .9s;
        }

        .fest-show__wave {
            transform-origin: -17px 377px;
            animation: festShowWave .5s ease-in-out infinite alternate;
        }

        .fest-show__banner {
            position: relative;
            display: block;
            padding: 0;
            border: 4px solid #fff;
            border-radius: 20px;
            overflow: hidden;
            background: #fff;
            box-shadow: 0 24px 60px rgba(0, 0, 0, .35);
            cursor: pointer;
            transition: transform .3s ease;
        }

        .fest-show__banner img {
            display: block;
            width: auto;
            height: auto;
            max-width: min(92vw, 1240px);
            max-height: calc(100vh - 150px);
        }

        .fest-show.is-revealed .fest-show__banner:hover { transform: scale(1.015); }

        .fest-show__banner:focus-visible,
        .fest-show__close:focus-visible {
            outline: 3px solid #ffc83d;
            outline-offset: 3px;
        }

        .fest-show__close {
            position: absolute;
            top: 18px;
            right: 18px;
            display: grid;
            place-items: center;
            width: 46px;
            height: 46px;
            padding: 0;
            border: 2px solid #fff;
            border-radius: 50%;
            background: #1a1447;
            color: #fff;
            box-shadow: 0 4px 14px rgba(0, 0, 0, .35);
            cursor: pointer;
        }

        .fest-show__close:hover { background: #c8372f; }

        @media (max-width: 767.98px) {
            .fest-gift {
                --gift-size: 72px;
                bottom: 12px; /* between the call and chat buttons */
            }


            .fest-show__banner { border-width: 3px; border-radius: 14px; }
        }

        /* Very narrow phones: lift it clear of the call button */
        @media (max-width: 359.98px) {
            .fest-gift { bottom: 84px; }
        }

        @keyframes festGiftIn {
            from { opacity: 0; transform: scale(0); }
            to { opacity: 1; transform: none; }
        }

        @keyframes festGiftWiggle {
            0%, 70%, 100% { transform: none; }
            75%, 85% { transform: rotate(-9deg) scale(1.06); }
            80%, 90% { transform: rotate(9deg) scale(1.06); }
        }

        @keyframes festShowRise {
            from { transform: translateY(calc(50vh + 50% + var(--balloon-h))); }
            to { transform: none; }
        }

        @keyframes festShowFade {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        @keyframes festShowSway {
            from { transform: rotate(-1.5deg); }
            to { transform: rotate(1.5deg); }
        }

        @keyframes festShowWave {
            from { transform: rotate(-8deg); }
            to { transform: rotate(14deg); }
        }

        /* No flight for visitors who ask for less motion: straight to the banner */
        @media (prefers-reduced-motion: reduce) {
            .fest-gift,
            .fest-gift__box,
            .fest-show::before,
            .fest-show.is-flying .fest-show__cargo { animation: none; transform: none; }

            .fest-show__balloon { display: none; }

            .fest-show__banner { transition: none; }
        }
    </style>

    <script>
        (function () {
            var gift = document.querySelector('[data-fest-gift]');
            var show = document.querySelector('[data-fest-show]');
            if (!gift || !show) return;

            if (typeof show.showModal !== 'function') {
                gift.style.display = 'none'; // very old browser: no dialog support
                return;
            }

            var stage = show.querySelector('[data-fest-stage]');
            var cargo = show.querySelector('[data-fest-cargo]');
            var banner = show.querySelector('[data-fest-show-banner]');

            var img = banner.querySelector('img');

            // Fetch the artwork only after the page itself has finished loading
            window.addEventListener('load', function () { img.loading = 'eager'; });

            // Opens the page's enquiry form with the gift's lead source. Pages
            // define openModal() / closeModal() differently (course pages expect
            // a popup id), so this works on the form directly.
            function openForm(leadSource) {
                var modal = document.getElementById('formModal');
                if (!modal) return;

                var source = modal.querySelector('input[name="source"]');
                var heading = modal.querySelector('h3');
                var pageSource = source ? source.value : '';

                if (source) source.value = leadSource;
                if (heading && heading.dataset.defaultTitle) heading.textContent = heading.dataset.defaultTitle;
                modal.style.display = modal.classList.contains('df-modal-overlay') ? 'flex' : 'block';

                function closeForm(event) {
                    if (event.target !== modal && !event.target.closest('[onclick^="closeModal"]')) return;
                    event.stopPropagation();
                    modal.style.display = 'none';
                }
                modal.addEventListener('click', closeForm, true);

                // Once closed, hand the form back with the page's own source, so
                // later enquiries from other buttons aren't counted as the gift's
                var watcher = new MutationObserver(function () {
                    if (modal.style.display !== 'none') return;
                    watcher.disconnect();
                    modal.removeEventListener('click', closeForm, true);
                    if (source && source.value === leadSource) source.value = pageSource;
                });
                watcher.observe(modal, { attributes: true, attributeFilter: ['style'] });
            }

            var BANNER_TIME = 1000; // how long the banner stays before the form opens (ms)
            var formTimer;

            // The banner has arrived: let it be seen, then move on to the form
            function reveal() {
                show.classList.add('is-revealed');
                clearTimeout(formTimer);
                formTimer = setTimeout(goToForm, BANNER_TIME);
            }

            function goToForm() {
                if (!show.open) return;
                show.close();
                openForm(banner.getAttribute('data-fest-show-banner'));
            }

            gift.addEventListener('click', function () {
                gift.classList.add('is-away');
                show.showModal();

                // Take off once the banner image is ready to paint, so it never
                // rises as a blank card; don't hold a slow connection past 1.5s.
                img.loading = 'eager';
                var launched = false;
                function launch() {
                    if (launched || !show.open) return;
                    launched = true;
                    show.classList.add('is-flying');
                    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) reveal();
                }
                if (img.decode) img.decode().then(launch, launch);
                setTimeout(launch, img.decode ? 1500 : 0);
            });

            stage.addEventListener('animationend', function (event) {
                if (event.target === cargo) reveal();
            });

            show.querySelector('[data-fest-show-close]').addEventListener('click', function () {
                show.close();
            });

            banner.addEventListener('click', goToForm); // no need to wait

            // The page shows through, so a click beside the banner closes it too
            stage.addEventListener('click', function (event) {
                if (event.target === stage && show.classList.contains('is-revealed')) show.close();
            });

            // Runs however the show is closed: button, banner, outside click or Esc
            show.addEventListener('close', function () {
                clearTimeout(formTimer); // closed by the visitor: don't open the form
                show.classList.remove('is-flying', 'is-revealed');
                gift.classList.remove('is-away');
            });

            // Keep the page behind from scrolling while the balloon flies over it
            ['wheel', 'touchmove'].forEach(function (type) {
                show.addEventListener(type, function (event) {
                    if (event.cancelable && !event.ctrlKey && !(event.touches && event.touches.length > 1)) {
                        event.preventDefault();
                    }
                }, { passive: false });
            });
        })();
    </script>
@endif
