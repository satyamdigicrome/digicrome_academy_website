<?php

namespace Tests\Feature;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

/** Does not write to the database, and all Google calls are faked. */
class CounsellingLandingTest extends TestCase
{
    private const PAGE = '/talk-to-career-expert';

    private const URL = '/book-free-counselling';

    protected function setUp(): void
    {
        parent::setUp();

        Http::preventStrayRequests();
        config([
            'services.lead_sheet.url' => 'https://script.example.test/exec',
            'services.lead_sheet.secret' => 'test-secret',
        ]);
    }

    private function lead(array $changes = []): array
    {
        return array_merge([
            'name' => 'Test Person',
            'phone' => '+91 98765 43210',
            'email' => 'test@example.com',
            'course' => 'cyber',
            'consent' => '1',
            'form' => 'Popup form',
            'cta' => 'Program card',
            'lead_id' => '6f1c1f0e-2f5d-4c1b-9a53-0a2d3b7f9c11',
            'utm_source' => 'google',
        ], $changes);
    }

    public function test_page_only_links_to_terms_privacy_phone_and_email(): void
    {
        $html = $this->get(self::PAGE)->assertOk()->getContent();

        preg_match_all('/<a\b[^>]*href="([^"]*)"/', $html, $links);
        $this->assertEqualsCanonicalizing(
            [route('privacy-policy'), route('terms-and-conditions'), 'tel:+911204538125', 'mailto:info@digicrome.com'],
            array_values(array_unique($links[1]))
        );
        $this->assertStringNotContainsString('script.example.test', $html);
        $this->assertStringNotContainsString('test-secret', $html);
    }

    public function test_lead_is_sent_to_the_sheet(): void
    {
        Http::fake(['script.example.test/*' => Http::response(['ok' => true])]);

        $this->postJson(self::URL, $this->lead())->assertOk()->assertExactJson(['ok' => true]);

        Http::assertSentCount(1);
        Http::assertSent(fn ($request) => $request['secret'] === 'test-secret'
            && $request['lead']['phone'] === '9876543210'
            && $request['lead']['course'] === 'AI-Specialized Cybersecurity Program'
            && $request['lead']['source'] === 'Website Counselling Landing Page'
            && $request['lead']['utm_source'] === 'google'
            && $request['lead']['lead_id'] === '6f1c1f0e-2f5d-4c1b-9a53-0a2d3b7f9c11');
    }

    #[DataProvider('badFields')]
    public function test_bad_details_are_refused(string $field, mixed $value): void
    {
        Http::fake();

        $this->postJson(self::URL, $this->lead([$field => $value]))
            ->assertUnprocessable()
            ->assertJsonValidationErrors($field);

        Http::assertNothingSent();
    }

    public static function badFields(): array
    {
        return [
            'no name' => ['name', ''],
            'short phone' => ['phone', '98765'],
            'landline' => ['phone', '1204538125'],
            'bad email' => ['email', 'nope'],
            'unknown course' => ['course', 'cooking'],
            'no consent' => ['consent', null],
        ];
    }

    public function test_visitor_is_told_when_the_sheet_does_not_confirm(): void
    {
        Http::fake(['script.example.test/*' => Http::sequence()
            ->push(['ok' => false, 'error' => 'Wrong secret'])
            ->push('<html>Google sign in</html>')
            ->pushStatus(500)]);

        for ($i = 0; $i < 3; $i++) {
            $this->postJson(self::URL, $this->lead())->assertStatus(502)->assertJson(['ok' => false]);
        }
    }

    public function test_visitor_is_told_when_the_sheet_cannot_be_reached(): void
    {
        Http::fake(fn () => throw new ConnectionException('timeout'));

        $this->postJson(self::URL, $this->lead())->assertStatus(502);
    }

    public function test_missing_settings_do_not_pretend_to_work(): void
    {
        config(['services.lead_sheet.url' => null]);

        $this->postJson(self::URL, $this->lead())->assertStatus(502);
    }

    public function test_bots_are_ignored(): void
    {
        Http::fake();

        $this->postJson(self::URL, $this->lead(['hp_note' => 'spam']))->assertOk();

        Http::assertNothingSent();
    }
}
