<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Mailgun, Postmark, AWS and more. This file provides the de facto
    | location for this type of information, allowing packages to have
    | a conventional file to locate the various service credentials.
    |
    */

    'postmark' => [
        'token' => env('POSTMARK_TOKEN'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'resend' => [
        'key' => env('RESEND_KEY'),
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

    'lead_integration' => [
        'url' => env('LEAD_INTEGRATION_URL', 'https://demo.digicrome.in/api/leads/submit'),
        'api_key' => env('LEAD_INTEGRATION_API_KEY'),
        'api_secret' => env('LEAD_INTEGRATION_API_SECRET'),
        'timeout' => (int) env('LEAD_INTEGRATION_TIMEOUT', 10),
    ],

    // Google Sheet for the /book-free-counselling page. See docs/counselling-lead-sheet.
    'lead_sheet' => [
        'url' => env('LEAD_SHEET_URL'),
        'secret' => env('LEAD_SHEET_SECRET'),
        'timeout' => (int) env('LEAD_SHEET_TIMEOUT', 20),
    ],

    'lead_email' => [
        'mailer' => env('LEAD_MAIL_MAILER', 'support_smtp'),
        'from_address' => env('LEAD_MAIL_FROM_ADDRESS', 'support@digicrome.com'),
        'from_name' => env('LEAD_MAIL_FROM_NAME', 'Digicrome Support'),
        'brand_name' => env('LEAD_EMAIL_BRAND_NAME', env('APP_NAME', 'Digicrome Academy')),
        'tagline' => env('LEAD_EMAIL_TAGLINE', 'Your trusted partner'),
        'subject' => env('LEAD_EMAIL_SUBJECT', 'Thank You for Your Enquiry'),
        'heading' => env('LEAD_EMAIL_HEADING', 'Thank You for Your Interest!'),
        'intro' => env('LEAD_EMAIL_INTRO', "We have successfully received your enquiry, and we're glad you chose to connect with us."),
        'message' => env('LEAD_EMAIL_MESSAGE', 'Our team has received your details and will review your request shortly. A member of our team will reach out to you soon to discuss how we can help.'),
        'next_steps_heading' => env('LEAD_EMAIL_NEXT_STEPS_HEADING', 'What happens next?'),
        'next_steps' => [
            env('LEAD_EMAIL_STEP_1', 'Our team reviews your enquiry.'),
            env('LEAD_EMAIL_STEP_2', 'We prepare the right information for your needs.'),
            env('LEAD_EMAIL_STEP_3', 'A team member contacts you to discuss the next steps.'),
        ],
        'address' => env('LEAD_EMAIL_ADDRESS', env('APP_ADDRESS')),
        'contact_email' => env('LEAD_EMAIL_CONTACT_EMAIL', env('LEAD_MAIL_FROM_ADDRESS', 'support@digicrome.com')),
        'phone' => env('LEAD_EMAIL_PHONE', env('APP_PHONE')),
        'footer_notice' => env('LEAD_EMAIL_FOOTER_NOTICE', 'This email was sent because you submitted an enquiry on our website.'),
    ],

];
