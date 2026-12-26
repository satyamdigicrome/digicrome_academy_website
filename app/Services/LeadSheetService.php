<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Adds a lead as one row in a Google Sheet, through the Apps Script web app
 * in docs/counselling-lead-sheet/Code.gs.
 */
class LeadSheetService
{
    /** @return bool true only when the sheet confirmed that the row is saved. */
    public function append(array $lead): bool
    {
        $url = (string) config('services.lead_sheet.url');
        $secret = (string) config('services.lead_sheet.secret');

        if ($url === '' || $secret === '') {
            Log::error('Lead sheet is not configured. Set LEAD_SHEET_URL and LEAD_SHEET_SECRET.');

            return false;
        }

        try {
            // Apps Script answers a POST with a redirect to the result, which the client follows.
            $response = Http::acceptJson()
                ->connectTimeout(5)
                ->timeout((int) config('services.lead_sheet.timeout', 20))
                ->post($url, ['secret' => $secret, 'lead' => $lead]);
        } catch (\Throwable $exception) {
            Log::error('Lead sheet request failed.', [
                'lead_id' => $lead['lead_id'] ?? null,
                'exception' => get_class($exception),
            ]);

            return false;
        }

        // Apps Script returns HTTP 200 even for errors and for its sign-in page,
        // so only an explicit "ok" counts as saved.
        if ($response->successful() && $response->json('ok') === true) {
            return true;
        }

        Log::error('Lead sheet did not save a lead.', [
            'lead_id' => $lead['lead_id'] ?? null,
            'status' => $response->status(),
            'error' => $response->json('error')
                ?? 'Reply was not JSON. Check that the web app is deployed with access set to "Anyone".',
        ]);

        return false;
    }
}
