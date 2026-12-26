/* Counselling landing page: popup form, lead submit, LinkedIn post viewer, sliders. */
(function () {
    'use strict';

    var params = new URLSearchParams(location.search);
    var UTM = ['utm_source', 'utm_medium', 'utm_campaign', 'utm_content'];
    var leadPopup = document.getElementById('lead-popup');
    var postPopup = document.getElementById('post-popup');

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
            isBusy: function () { return busy; },
            again: done.querySelector('[data-lead-again]')
        };
    }

    var heroForm = setupForm(document.querySelector('#hero-form [data-lead-form]'));
    var popupForm = setupForm(leadPopup.querySelector('[data-lead-form]'));

    heroForm.again.addEventListener('click', function () {
        heroForm.reset();
        heroForm.fields.name.focus();
    });
    popupForm.again.addEventListener('click', function () { leadPopup.close(); });

    // /book-free-counselling?course=cyber preselects a course, as on the example page.
    var wanted = params.get('course');
    if (wanted && Array.prototype.some.call(heroForm.fields.course.options, function (o) { return o.value === wanted; })) {
        [heroForm, popupForm].forEach(function (form) { form.fields.course.value = wanted; });
    }

    /* ---------- Popups ---------- */

    document.addEventListener('click', function (event) {
        var opener = event.target.closest('[data-open-form]');
        if (opener) {
            if (postPopup.open) postPopup.close();
            if (popupForm.isDone()) popupForm.reset();
            if (!popupForm.isBusy()) {
                if (opener.dataset.course) popupForm.fields.course.value = opener.dataset.course;
                popupForm.fields.course.dispatchEvent(new Event('change'));
                popupForm.fields.cta.value = opener.dataset.cta;
            }
            leadPopup.showModal();
            leadPopup.querySelector('.pop-card').scrollTop = 0;
            if (!popupForm.isBusy()) popupForm.fields.name.focus();
            return;
        }

        var post = event.target.closest('[data-open-post]');
        if (post) {
            var frame = document.createElement('iframe');
            frame.setAttribute('sandbox', 'allow-scripts allow-same-origin');
            frame.title = 'LinkedIn post by a Digicrome learner';
            frame.src = post.dataset.openPost;
            var view = postPopup.querySelector('[data-post-view]');
            view.replaceChildren(frame);
            postPopup.showModal();
            return;
        }

        if (event.target.closest('[data-close]')) event.target.closest('dialog').close();
    });

    // Close on a click outside the card, but not when a text selection ends outside it.
    [leadPopup, postPopup].forEach(function (dialog) {
        var pressedOutside = false;
        dialog.addEventListener('mousedown', function (event) { pressedOutside = event.target === dialog; });
        dialog.addEventListener('click', function (event) {
            if (pressedOutside && event.target === dialog) dialog.close();
        });
    });
    postPopup.addEventListener('close', function () {
        postPopup.querySelector('[data-post-view]').replaceChildren();
    });

    /* ---------- Sliders ---------- */

    document.querySelectorAll('[data-slider]').forEach(function (slider) {
        var track = slider.querySelector('[data-track]');
        var prev = slider.querySelector('[data-prev]');
        var next = slider.querySelector('[data-next]');

        function move(direction) {
            var card = track.firstElementChild;
            var step = card.offsetWidth + parseFloat(getComputedStyle(track).columnGap || 0);
            var count = Math.max(1, Math.floor(track.clientWidth / step));
            track.scrollBy({ left: direction * count * step, behavior: 'smooth' });
        }
        function update() {
            var max = track.scrollWidth - track.clientWidth;
            prev.disabled = track.scrollLeft <= 4;
            next.disabled = track.scrollLeft >= max - 4;
            prev.parentNode.hidden = max <= 4;
        }

        prev.addEventListener('click', function () { move(-1); });
        next.addEventListener('click', function () { move(1); });
        track.addEventListener('scroll', update, { passive: true });
        window.addEventListener('resize', update);
        update();
    });

    /* ---------- "Read more" on long reviews, opens in place ---------- */

    function markLongReviews() {
        document.querySelectorAll('[data-clamp]').forEach(function (text) {
            var more = text.parentNode.querySelector('[data-more]');
            if (more.getAttribute('aria-expanded') === 'true') return;
            more.hidden = text.scrollHeight <= text.clientHeight + 2;
        });
    }
    document.querySelectorAll('[data-more]').forEach(function (more) {
        more.addEventListener('click', function () {
            var open = more.getAttribute('aria-expanded') !== 'true';
            more.setAttribute('aria-expanded', String(open));
            more.textContent = open ? 'Show less' : 'Read more';
            more.parentNode.querySelector('[data-clamp]').classList.toggle('is-open', open);
        });
    });
    markLongReviews();
    window.addEventListener('resize', markLongReviews);
    if (document.fonts && document.fonts.ready) document.fonts.ready.then(markLongReviews);
})();
