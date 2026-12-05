{{--
    Program channels: "Choose your frequency."
    Real programs come from $header_courses (shared by AppServiceProvider, same list as the header "Programs" menu).
--}}
@php
    $pchAccents = [
        ['#a78bfa', '#1f1a2b'], // purple
        ['#a3e635', '#1b2017'], // green
        ['#60a5fa', '#161e28'], // blue
        ['#f59e0b', '#241d12'], // amber
        ['#f472b6', '#26171f'], // pink
    ];

    $pchCourses = collect($header_courses ?? [])->values();

    // "Post Graduate Program in X" -> kicker "Post Graduate Program", title "X".
    $pchSplit = function (string $name): array {
        $patterns = [
            'Post Graduate Program' => '/^\s*(post\s*graduate\s*program|pgp)\s*(in|of|for)?\s*/i',
            'Advance Certification' => '/^\s*advanced?\s*certification(\s*program)?\s*(in|of|for)?\s*/i',
            'Certification Program' => '/^\s*certification(\s*program)?\s*(in|of|for)?\s*/i',
        ];
        foreach ($patterns as $kicker => $re) {
            if (preg_match($re, $name)) {
                $title = trim(preg_replace($re, '', $name));
                return [$kicker, $title !== '' ? $title : $name];
            }
        }
        return ['Professional Program', $name];
    };
@endphp

@if ($pchCourses->isNotEmpty())
<section class="pch">
    <div class="container">
        <div class="pch-head">
            <div>
                <p class="pch-eyebrow"><span></span>Program channels</p>
                <h2 class="pch-title">Choose your frequency<span>.</span></h2>
            </div>
            <a href="{{ route('course') }}" class="pch-all">All programs
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M6 18L18 6M8 6h10v10"/></svg>
            </a>
        </div>

        <div class="pch-grid">
            @foreach ($pchCourses as $i => $course)
                @php
                    [$accent, $tint] = $pchAccents[$i % count($pchAccents)];
                    [$kicker, $title] = $pchSplit($course->name);
                @endphp
                <a href="{{ route('course_details', ['slug' => $course->slug]) }}" class="pch-card"
                   style="--accent: {{ $accent }}; --tint: {{ $tint }};"
                   aria-label="{{ $course->aria_label ?: $course->name }}">
                    <div class="pch-body">
                        <span class="pch-badge">CH. {{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }} <i></i></span>
                        <p class="pch-kicker">{{ $kicker }}</p>
                        <h3 class="pch-name">{{ $title }}</h3>
                        <p class="pch-meta">
                            @if ($course->course_duration){{ $course->course_duration }} <span>/</span> @endif Online
                        </p>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>

<style>
    .pch { background: #111114; padding: 56px 0 60px; }
    .pch-head { display: flex; justify-content: space-between; align-items: flex-end; gap: 16px; margin-bottom: 26px; flex-wrap: wrap; }
    .pch-eyebrow { display: flex; align-items: center; gap: 10px; margin: 0 0 6px; font-family: "Courier New", ui-monospace, monospace; font-weight: 700; font-size: 11px; letter-spacing: .2em; text-transform: uppercase; color: #a3e635; }
    .pch-eyebrow span { width: 22px; height: 2px; background: #a3e635; display: inline-block; }
    .pch-title { margin: 0; color: #fff; font-size: clamp(1.6rem, 3vw, 2.4rem); font-weight: 600; letter-spacing: -.03em; line-height: 1.1; }
    .pch-title span { color: #a3e635; }
    .pch-all { display: inline-flex; align-items: center; gap: 10px; color: #fff; font-weight: 600; font-size: .95rem; text-decoration: none; }
    .pch-all:hover { color: #a3e635; }
    .pch-all svg { transition: transform .2s; }
    .pch-all:hover svg { transform: translate(3px, -3px); }

    .pch-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 18px; }
    .pch-card { display: flex; flex-direction: column; border-radius: 10px; overflow: hidden; background: var(--tint); border: 1px solid rgba(255,255,255,.1); text-decoration: none; transition: transform .25s, border-color .25s, box-shadow .25s; }
    .pch-card:hover { transform: translateY(-4px); border-color: var(--accent); box-shadow: 0 14px 30px -16px var(--accent); }

    .pch-badge { align-self: flex-start; margin-bottom: 18px; display: inline-flex; align-items: center; gap: 8px; padding: 5px 9px; background: rgba(10,10,14,.85); border: 1px solid rgba(255,255,255,.18); border-radius: 4px; color: #fff; font-family: "Courier New", ui-monospace, monospace; font-weight: 700; font-size: 10px; letter-spacing: .18em; }
    .pch-badge i { width: 6px; height: 6px; border-radius: 50%; background: var(--accent); }

    .pch-body { padding: 20px 20px 22px; border-top: 3px solid var(--accent); display: flex; flex-direction: column; flex: 1; }
    .pch-kicker { margin: 0 0 10px; font-family: "Courier New", ui-monospace, monospace; font-weight: 700; font-size: 10px; letter-spacing: .16em; text-transform: uppercase; color: var(--accent); }
    .pch-name { margin: 0 0 14px; color: #fff; font-size: 1.1rem; font-weight: 600; line-height: 1.3; letter-spacing: -.01em; }
    .pch-meta { margin: auto 0 0; color: #b8b8c2; font-size: .85rem; }
    .pch-meta span { color: #5f5f69; margin: 0 4px; }

    @media (max-width: 575px) {
        .pch { padding: 40px 0 44px; }
        .pch-grid { grid-template-columns: 1fr; }
    }
</style>
@endif
