{{-- Lead form for the counselling landing page. Used in the hero and in the popup.
     $prefix keeps the field ids unique, $formName is what the Google Sheet shows. --}}
<form class="lf" method="post" action="{{ route('landing.counselling.lead') }}" data-lead-form data-phone="{{ $phone }}">
    <input type="hidden" name="form" value="{{ $formName }}">
    <input type="hidden" name="cta" value="{{ $formName }}">
    <div class="lf-trap" aria-hidden="true">
        <label>Leave this empty <input type="text" name="hp_note" tabindex="-1" autocomplete="off"></label>
    </div>

    <div class="lf-field">
        <label for="{{ $prefix }}-name">Full name</label>
        <input id="{{ $prefix }}-name" name="name" autocomplete="name" maxlength="100" required
            aria-describedby="{{ $prefix }}-name-err">
        <p class="lf-err" id="{{ $prefix }}-name-err" data-error-for="name"></p>
    </div>

    <div class="lf-field">
        <label for="{{ $prefix }}-phone">Mobile number</label>
        <div class="lf-phone">
            <span aria-hidden="true">+91</span>
            <input id="{{ $prefix }}-phone" name="phone" type="tel" inputmode="numeric" autocomplete="tel-national"
                maxlength="16" required aria-describedby="{{ $prefix }}-phone-err">
        </div>
        <p class="lf-err" id="{{ $prefix }}-phone-err" data-error-for="phone"></p>
    </div>

    <div class="lf-field">
        <label for="{{ $prefix }}-email">Email</label>
        <input id="{{ $prefix }}-email" name="email" type="email" autocomplete="email" maxlength="255" required
            aria-describedby="{{ $prefix }}-email-err">
        <p class="lf-err" id="{{ $prefix }}-email-err" data-error-for="email"></p>
    </div>

    <div class="lf-field">
        <label for="{{ $prefix }}-course">Interested course</label>
        <select id="{{ $prefix }}-course" name="course" required aria-describedby="{{ $prefix }}-course-err">
            <option value="">Select a course</option>
            @foreach ($courses as $key => $course)
                <option value="{{ $key }}">{{ $course['name'] }}</option>
            @endforeach
        </select>
        <p class="lf-err" id="{{ $prefix }}-course-err" data-error-for="course"></p>
    </div>

    <div class="lf-field">
        <div class="lf-consent">
            <input id="{{ $prefix }}-consent" type="checkbox" name="consent" value="1" required
                aria-describedby="{{ $prefix }}-consent-err">
            <label for="{{ $prefix }}-consent">I agree to be contacted by Digicrome by call, email or WhatsApp.
                <a href="{{ route('privacy-policy') }}" target="_blank" rel="noopener">Privacy Policy</a></label>
        </div>
        <p class="lf-err" id="{{ $prefix }}-consent-err" data-error-for="consent"></p>
    </div>

    <button type="submit" class="btn btn-wide"><span data-submit-label>Request a callback</span></button>
    <p class="lf-status" role="alert" data-status></p>
</form>

<div class="lf-done" data-lead-done tabindex="-1" hidden>
    <svg viewBox="0 0 64 64" aria-hidden="true"><circle cx="32" cy="32" r="29" /><path d="M20 33l8.5 8.5L45 24" /></svg>
    <p class="lf-done-title">Thank you</p>
    <p>Our counsellor will call you.</p>
    <button type="button" class="btn btn-quiet" data-lead-again>{{ $doneLabel }}</button>
</div>
