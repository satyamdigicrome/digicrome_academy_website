{{-- Lead form for the counselling landing page. Used in the hero and in the popup.
     $prefix keeps the field ids unique, $formName is what the Google Sheet shows. --}}
<form method="post" action="{{ route('landing.counselling.lead') }}" data-lead-form data-phone="{{ $phone }}">
    <h2>Book free counselling</h2>
    <p class="s">Fill in your details and our counsellor will call you.</p>
    <input type="hidden" name="form" value="{{ $formName }}">
    <input type="hidden" name="cta" value="{{ $formName }}">
    <div class="hp" aria-hidden="true">
        <label>Leave this empty<input type="text" name="hp_note" tabindex="-1" autocomplete="off"></label>
    </div>

    <label for="{{ $prefix }}-name">Full name</label>
    <input id="{{ $prefix }}-name" type="text" name="name" autocomplete="name" maxlength="100" required
        aria-describedby="{{ $prefix }}-name-err">
    <div class="err" id="{{ $prefix }}-name-err" data-error-for="name"></div>

    <label for="{{ $prefix }}-phone">Mobile number</label>
    <div class="phone"><span>+91</span><input id="{{ $prefix }}-phone" type="tel" name="phone" inputmode="numeric"
            autocomplete="tel-national" maxlength="16" placeholder="10-digit number" required
            aria-describedby="{{ $prefix }}-phone-err"></div>
    <div class="err" id="{{ $prefix }}-phone-err" data-error-for="phone"></div>

    <label for="{{ $prefix }}-email">Email</label>
    <input id="{{ $prefix }}-email" type="email" name="email" autocomplete="email" maxlength="255" required
        aria-describedby="{{ $prefix }}-email-err">
    <div class="err" id="{{ $prefix }}-email-err" data-error-for="email"></div>

    <label for="{{ $prefix }}-course">Interested course</label>
    <select id="{{ $prefix }}-course" name="course" required aria-describedby="{{ $prefix }}-course-err">
        <option value="">Select a course</option>
        @foreach ($courseOptions as $key => $name)
            <option value="{{ $key }}">{{ $name }}</option>
        @endforeach
    </select>
    <div class="err" id="{{ $prefix }}-course-err" data-error-for="course"></div>

    <label class="cons" style="font-weight:400;margin:14px 0"><input type="checkbox" name="consent" value="1" required
            aria-describedby="{{ $prefix }}-consent-err"><span>I agree to be contacted by Digicrome by call, email or
            WhatsApp. <a href="{{ route('privacy-policy') }}" target="_blank" rel="noopener">Privacy
                Policy</a></span></label>
    <div class="err" id="{{ $prefix }}-consent-err" data-error-for="consent" style="margin:-6px 0 12px"></div>

    <button class="btn" type="submit"><span data-submit-label>Request a callback</span></button>
    <div class="err" role="alert" data-status></div>
</form>
<div class="done" role="status" data-lead-done tabindex="-1" hidden>
    <h3>Thank you!</h3>
    <p>Our counsellor will call you on your mobile number.</p>
</div>
