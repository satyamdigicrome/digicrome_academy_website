@php($christmas = \App\Support\FestiveSeason::decor())

@if (($christmas['key'] ?? null) === 'christmas')
    <div class="christmas-sale-strip" aria-label="Christmas skills sale">
        <button type="button" class="christmas-sale-strip__badge" data-christmas-sale-source="{{ $christmas['lead_source'] }}">Christmas &amp; New Year Sale</button>
        <div class="christmas-sale-strip__ticker" aria-label="Explore programs, learn practical skills, and start the new year with a fresh career goal">
            <div class="christmas-sale-strip__track" aria-hidden="true">
                <span>Explore industry-focused programs</span><i></i>
                <span>Build practical skills for your next step</span><i></i>
                <span>Learn with expert guidance</span><i></i>
                <span>Make the new year a fresh start</span><i></i>
                <span>Explore industry-focused programs</span><i></i>
                <span>Build practical skills for your next step</span><i></i>
                <span>Learn with expert guidance</span><i></i>
                <span>Make the new year a fresh start</span><i></i>
            </div>
        </div>
    </div>
    <style>
        .christmas-sale-strip{position:relative;z-index:6;min-height:40px;overflow:hidden;display:flex;align-items:center;gap:20px;padding:5px 24px;color:#fff;background:linear-gradient(100deg,#13103d,#211a58 55%,#171341);border-bottom:1px solid rgba(255,255,255,.12)}
        .christmas-sale-strip__badge{position:relative;z-index:2;flex:0 0 auto;padding:6px 13px;border:1px solid rgba(255,211,107,.52);border-radius:999px;color:#ffe08a;background:linear-gradient(120deg,rgba(255,193,53,.16),rgba(255,255,255,.05));box-shadow:0 3px 12px rgba(0,0,0,.14);font-family:inherit;font-size:11px;font-weight:800;letter-spacing:.35px;text-transform:uppercase;white-space:nowrap;cursor:pointer}
        .christmas-sale-strip__ticker{min-width:0;flex:1;overflow:hidden;mask-image:linear-gradient(90deg,transparent,#000 3%,#000 97%,transparent)}
        .christmas-sale-strip__track{display:flex;width:max-content;align-items:center;gap:30px;animation:christmasTicker 42s linear infinite}
        .christmas-sale-strip__track span{color:rgba(255,255,255,.9);font-size:12px;font-weight:500;white-space:nowrap}
        .christmas-sale-strip__track{white-space:nowrap;flex-wrap:nowrap}
        .christmas-sale-strip__track i{width:5px;height:5px;flex:0 0 auto;border-radius:50%;background:#ffd36b;box-shadow:0 0 8px rgba(255,211,107,.55)}
        @keyframes christmasTicker{from{transform:translateX(-52%)}to{transform:translateX(0)}}
        @media(max-width:767.98px){.christmas-sale-strip{position:fixed;top:0;left:0;right:0;z-index:1100;height:40px;min-height:40px;display:flex;align-items:center;gap:8px;padding:4px 8px;white-space:nowrap}.christmas-sale-strip__badge{display:inline-flex;max-width:145px;padding:4px 7px;font-size:8px;letter-spacing:.15px}.christmas-sale-strip__ticker{display:block;min-width:0;flex:1;margin:0;white-space:nowrap;mask-image:linear-gradient(90deg,transparent,#000 4%,#000 96%,transparent)}.christmas-sale-strip__track{gap:13px;animation-duration:34s;white-space:nowrap;flex-wrap:nowrap}.christmas-sale-strip__track span{font-size:9px;white-space:nowrap}.fest-christmas .mobile-menu-area.sticky{top:40px!important}}
        @media(prefers-reduced-motion:reduce){.christmas-sale-strip__track{animation:none;transform:none}}
    </style>
    <script>
        (function () {
            var badge = document.querySelector('[data-christmas-sale-source]');
            if (!badge) return;

            badge.addEventListener('click', function () {
                var source = badge.getAttribute('data-christmas-sale-source');
                var homeForm = document.getElementById('formModal');
                var courseForm = document.getElementById('applyNowPopup');
                var leadForm = courseForm || homeForm;
                var sourceInput = leadForm && leadForm.querySelector('input[name="source"]');

                if (sourceInput) sourceInput.value = source;
                if (typeof window.openModal !== 'function') return;

                if (courseForm) {
                    window.openModal('applyNowPopup');
                } else {
                    window.openModal(source);
                }
                if (sourceInput) sourceInput.value = source;
            });
        })();
    </script>
@endif
