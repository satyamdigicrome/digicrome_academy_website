<?php

namespace App\Http\Controllers;

use App\Models\LinkedinStudentsReview;
use App\Models\StudentStory;
use App\Models\Testimonial;
use App\Services\LeadSheetService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class CounsellingLandingController extends Controller
{
    private const SOURCE = 'Website Counselling Landing Page';

    private const PHONE = '0120-453-8125';

    /** "months" only sets the length of the bar on the card. */
    private const COURSES = [
        'pgp_dsai' => [
            'name' => 'PG Program in Data Science and Artificial Intelligence',
            'duration' => '11 months',
            'months' => 11,
            'details' => ['Live classes + 12-month live internship', '40+ tools', 'No-cost EMI available'],
        ],
        'ai_ml' => [
            'name' => 'Advanced Certification in AI and Machine Learning',
            'duration' => '9 months',
            'months' => 9,
            'details' => ['Weekend live classes', 'Career support'],
        ],
        'daml' => [
            'name' => 'Advanced Certification in Data Analytics and ML',
            'duration' => '6 months',
            'months' => 6,
            'details' => ['Weekend live classes', 'Morning or evening batch'],
        ],
        'da_genai' => [
            'name' => 'Data Analytics with Generative AI',
            'duration' => '6 months',
            'months' => 6,
            'details' => ['Live online classes', 'Analytics and Gen AI tools'],
        ],
        'ai_tools' => [
            'name' => 'AI Tools Mastery Program',
            'duration' => '45 days',
            'months' => 1.5,
            'details' => ['Beginner friendly', 'Certificate of completion'],
        ],
        'cyber' => [
            'name' => 'AI-Specialized Cybersecurity Program',
            'duration' => '9 months',
            'months' => 9,
            'details' => ['21 modules', 'Cyber Security and the Security of AI'],
        ],
    ];

    public function show()
    {
        return view('landing.counselling', [
            'courses' => self::COURSES,
            'phone' => self::PHONE,
            'feedbacks' => LinkedinStudentsReview::whereNotNull('iframe_link')->latest()->take(6)->get(),
            'testimonials' => Testimonial::latest()->take(12)->get(),
            'studentStories' => StudentStory::latest()->take(12)->get(),
        ]);
    }

    public function storeLead(Request $request, LeadSheetService $sheet): JsonResponse
    {
        // Hidden field that people never see; only bots fill it.
        if ($request->filled('hp_note')) {
            return response()->json(['ok' => true]);
        }

        $request->merge(['phone' => $this->normalisePhone((string) $request->input('phone'))]);

        $validated = $request->validate([
            'name' => 'required|string|min:2|max:100',
            'phone' => ['required', 'regex:/^[6-9][0-9]{9}$/'],
            'email' => 'required|email|max:255',
            'course' => ['required', 'string', Rule::in(array_keys(self::COURSES))],
            'consent' => 'accepted',
            'form' => ['nullable', Rule::in(['Hero form', 'Popup form'])],
            'cta' => 'nullable|string|max:100',
            'lead_id' => 'nullable|uuid',
            'utm_source' => 'nullable|string|max:255',
            'utm_medium' => 'nullable|string|max:255',
            'utm_campaign' => 'nullable|string|max:255',
            'utm_content' => 'nullable|string|max:255',
        ], [
            'name.*' => 'Please enter your full name.',
            'phone.*' => 'Please enter a valid 10-digit mobile number.',
            'email.*' => 'Please enter a valid email address.',
            'course.*' => 'Please select a course.',
            'consent.*' => 'Please tick this box so we can contact you.',
        ]);

        $saved = $sheet->append([
            'submitted_at' => now('Asia/Kolkata')->format('Y-m-d H:i:s'),
            'name' => $validated['name'],
            'phone' => $validated['phone'],
            'email' => $validated['email'],
            'course' => self::COURSES[$validated['course']]['name'],
            'form' => $validated['form'] ?? '',
            'cta' => $validated['cta'] ?? '',
            'source' => self::SOURCE,
            'utm_source' => $validated['utm_source'] ?? '',
            'utm_medium' => $validated['utm_medium'] ?? '',
            'utm_campaign' => $validated['utm_campaign'] ?? '',
            'utm_content' => $validated['utm_content'] ?? '',
            'consent' => 'Yes',
            // Stays the same when the visitor retries, so the sheet can skip duplicates.
            'lead_id' => $validated['lead_id'] ?? (string) Str::uuid(),
        ]);

        if (! $saved) {
            return response()->json([
                'ok' => false,
                'message' => 'We could not send your details. Please try again or call ' . self::PHONE . '.',
            ], 502);
        }

        return response()->json(['ok' => true]);
    }

    /** Turns "+91 98765 43210" or "098765 43210" into "9876543210". */
    private function normalisePhone(string $phone): string
    {
        $digits = preg_replace('/\D+/', '', $phone);

        return preg_replace('/^(?:91|0)(?=\d{10}$)/', '', $digits);
    }
}
