<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\SubmissionType;
use App\Models\Page;
use App\Models\PageSubmission;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SubmissionsAntiSpamTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_guest_can_submit_rsvp_wish_and_see_it_publicly(): void
    {
        $response = $this->post('/romeo-juliet/submit', [
            'submission_type' => SubmissionType::RSVP_WISH->value,
            'sender_name' => 'Rizky Pratama',
            'attendance_status' => 'hadir',
            'guest_count' => 2,
            'message' => 'Selamat berbahagia untuk kedua mempelai, semoga sakinah mawaddah warahmah.',
            'website_url' => '',
            'form_rendered_at' => encrypt((string) now()->subSeconds(5)->timestamp),
        ]);

        $response->assertRedirect('/romeo-juliet');
        $this->assertDatabaseHas('page_submissions', [
            'sender_name' => 'Rizky Pratama',
            'attendance_status' => 'hadir',
        ]);

        $this->get('/romeo-juliet')->assertOk()->assertSee('Rizky Pratama');
    }

    public function test_honeypot_fast_bot_url_spam_and_banned_words_are_blocked(): void
    {
        // Honeypot filled
        $this->post('/romeo-juliet/submit', [
            'submission_type' => SubmissionType::RSVP_WISH->value,
            'sender_name' => 'Bot',
            'attendance_status' => 'hadir',
            'message' => 'Halo',
            'website_url' => 'https://spam.example',
            'form_rendered_at' => encrypt((string) now()->subSeconds(5)->timestamp),
        ])->assertSessionHasErrors(['website_url']);

        // Too fast (< 2 seconds)
        $this->post('/romeo-juliet/submit', [
            'submission_type' => SubmissionType::RSVP_WISH->value,
            'sender_name' => 'Fast Bot',
            'attendance_status' => 'hadir',
            'message' => 'Ucapan cepat sekali',
            'website_url' => '',
            'form_rendered_at' => encrypt((string) now()->timestamp),
        ])->assertSessionHasErrors(['form_rendered_at']);

        // URL inside RSVP wish message blocked (comment link spam)
        $this->post('/romeo-juliet/submit', [
            'submission_type' => SubmissionType::RSVP_WISH->value,
            'sender_name' => 'Link Spammer',
            'attendance_status' => 'hadir',
            'message' => 'Cek promo murah di https://spammer.xyz sekarang',
            'website_url' => '',
            'form_rendered_at' => encrypt((string) now()->subSeconds(5)->timestamp),
        ])->assertSessionHasErrors(['message']);

        // Banned gambling words blocked
        $this->post('/romeo-juliet/submit', [
            'submission_type' => SubmissionType::RSVP_WISH->value,
            'sender_name' => 'Agen',
            'attendance_status' => 'hadir',
            'message' => 'Daftar slot gacor maxwin hari ini',
            'website_url' => '',
            'form_rendered_at' => encrypt((string) now()->subSeconds(5)->timestamp),
        ])->assertSessionHasErrors(['message']);
    }

    public function test_owner_can_moderate_submissions_and_export_safe_csv(): void
    {
        $owner = User::query()->where('email', 'agency@slira.id')->firstOrFail();
        $page = Page::query()->where('slug', 'romeo-juliet')->firstOrFail();

        $submission = PageSubmission::create([
            'page_id' => $page->id,
            'submission_type' => SubmissionType::RSVP_WISH,
            'sender_name' => '=HYPERLINK("http://evil.com")',
            'attendance_status' => 'hadir',
            'guest_count' => 1,
            'message' => 'Ucapan uji CSV',
            'is_approved' => true,
        ]);

        // Toggle hide
        $this->actingAs($owner)->patch(route('dashboard.submissions.toggle', $submission))
            ->assertRedirect();
        $this->assertFalse($submission->fresh()->is_approved);

        // Export CSV neutralizes formula injection with leading quote
        $csv = $this->actingAs($owner)->get(route('dashboard.pages.submissions.export', $page));
        $csv->assertOk();
        $content = $csv->streamedContent();
        $this->assertStringContainsString("'=HYPERLINK", $content);
    }
}
