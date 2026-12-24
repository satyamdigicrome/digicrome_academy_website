<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Festive Season Theme
    |--------------------------------------------------------------------------
    |
    | A temporary, date-driven theme: twinkling lights falling through the
    | header, a one-time petal / sparkle shower, and on the homepage a
    | clickable banner above the hero, a canopy of lights across the hero and
    | a greeting card with rotating quotes. Each phase switches itself on and off by date
    | (Asia/Kolkata, both ends inclusive), so nothing needs to be removed by
    | hand once the season is over.
    |
    | Set FESTIVE_THEME=false in .env to switch everything off immediately.
    | Add ?festive=diwali (or any phase key) to a URL to preview a phase
    | outside its dates; ?festive=off previews the site without the theme.
    |
    */

    'enabled' => env('FESTIVE_THEME', true),

    'phases' => [

        // Mahalaya (10 Oct) through the day after Vijaya Dashami (21 Oct 2026).
        'durga-puja' => [
            'starts' => '2026-10-10',
            'ends' => '2026-10-22',

            'eyebrow' => 'Shubho Durga Puja',

            // Homepage banner above the hero; clicking it opens the enquiry
            // form. Swap in your own artwork any time (webp/jpg/png all work),
            // updating width/height to match the new files.
            'banner' => [
                'desktop' => ['src' => 'assets/images/festive/durga-puja-banner-desktop.webp', 'width' => 1600, 'height' => 600],
                'mobile' => ['src' => 'assets/images/festive/durga-puja-banner-mobile.webp', 'width' => 900, 'height' => 760],
                'alt' => 'Shubho Durga Puja from Digicrome: this Puja, gift a friend Data Science & AI. Enquire now.',
            ],

            'title' => 'This Puja, gift a friend the power of Data Science',
            'text' => 'Celebrate the festival of strength by helping someone you care about start a career in Data Science & AI. Refer a friend and earn exciting rewards when they enroll.',
            'lead_source' => 'Website Festive offer',

            'quotes' => [
                'May Maa Durga bless you with the strength to learn, the courage to grow, and the power of Data Science.',
                'This Durga Puja, the best gift for your friend is not a sweet box — it is a career in Data Science.',
                'Just as good triumphs over evil, may data-driven decisions triumph over guesswork in your career.',
                'Pandal hopping with friends? Take them on a bigger journey this Puja — Data Science & AI.',
                'Share the festive joy: refer a friend to Digicrome and both of you start the season with a reward.',
            ],
        ],

        // Lead-up to Diwali (8 Nov) through the day after Bhai Dooj (10 Nov 2026).
        'diwali' => [
            'starts' => '2026-10-23',
            'ends' => '2026-11-11',

            'eyebrow' => 'Happy Diwali',

            'banner' => [
                'desktop' => ['src' => 'assets/images/festive/durga-puja-banner-desktop.webp', 'width' => 1600, 'height' => 600],
                'mobile' => ['src' => 'assets/images/festive/durga-puja-banner-mobile.webp', 'width' => 900, 'height' => 760],
                'alt' => 'Happy Diwali from Digicrome: this Diwali, gift a friend Data Science & AI. Enquire now.',
            ],

            // Countdown shown just below the banner. 'ends' is a date-time in
            // Asia/Kolkata (e.g. '2026-11-10 23:59:59'); leave it null to count
            // down to the end of the current day (it rolls over at midnight).
            // Remove this block to hide the countdown.
            'countdown' => [
                'label' => 'Festive offer ends in',
                'ends' => null,
                'suffix' => 'Left',
                'cta' => 'Claim Offer',
            ],

            'title' => 'This Diwali, light up a friend’s career with Data Science',
            'text' => 'A diya lights one home; a skill lights a whole future. Gift a friend the reward of learning Data Science & AI this festive season — and earn exciting rewards when they enroll.',
            'lead_source' => 'Website Festive offer',

            'quotes' => [
                'This Diwali, gift your friend something brighter than diyas — a career in Data Science.',
                'Let the lights of Diwali guide you from raw data to real insights.',
                'Sweets last a day, crackers last a minute — Data Science skills last a lifetime.',
                'May Maa Lakshmi bless you with growth — and may your models grow more accurate every day.',
                'Light a diya at home, and light up a friend’s future: refer them to Digicrome and earn a reward.',
            ],
        ],

        'coming-soon' => [
            'starts' => '2026-11-13',
            'ends' => '2026-11-30',

            'banner_only' => true,

            'eyebrow' => 'Coming Soon',

            'banner' => [
                'desktop' => ['src' => 'assets/images/festive/coming-soon-banner-desktop.webp', 'width' => 2172, 'height' => 724],
                'mobile' => ['src' => 'assets/images/festive/coming-soon-banner-mobile.webp', 'width' => 1672, 'height' => 941],
                'alt' => 'Coming soon: something big is coming. A milestone built by our learners. Get ready to meet the people who changed their careers.',
            ],

            'lead_source' => 'Website Coming Soon banner',
        ],

        // A site-wide winter theme for the Christmas season.
        'christmas' => [
            'starts' => '2026-12-01',
            'ends' => '2026-12-31',
            // 'banner_only' => true,
            'eyebrow' => 'Merry Christmas',
            'banner' => [
                'desktop' => ['src' => 'assets/images/festive/christmas-banner-desktop.webp', 'width' => 2172, 'height' => 724],
                'mobile' => ['src' => 'assets/images/festive/christmas-banner-mobile.webp', 'width' => 1672, 'height' => 941],
                'alt' => 'Merry Christmas from Digicrome. Give the gift of a brighter career with Data Science and AI.',
            ],
            'title' => 'Give the gift of a brighter career this Christmas',
            'text' => 'Make this season shine with practical skills, expert guidance, and a fresh start for the year ahead.',
            'lead_source' => 'Website Christmas offer',

            // Floating gift box on every page: a balloon flight that reveals
            // the banner above (components/festive-gift), then opens the enquiry
            // form with this lead source. 'label' is the text on the green bar.
            // Remove this block to hide the gift.
            'gift' => [
                'label' => 'Avail the Discount',
                'lead_source' => 'Website Christmas Gift Box',
            ],

            'quotes' => [
                'Make room under the tree for a new skill and a brighter career.',
                'A little learning can make the year ahead shine.',
                'Warm wishes for a season full of growth and new beginnings.',
            ],
        ],

    ],

];
