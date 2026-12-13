<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Enums\PageType;
use App\Enums\SubmissionType;
use App\Http\Requests\StoreSubmissionRequest;
use App\Models\Page;
use App\Models\PageSubmission;
use App\Services\LiteSpeedPurgeService;
use App\Services\PageAnalyticsService;
use App\Services\TemplateRegistry;
use App\Services\VCardService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PublicPageController extends Controller
{
    public function __construct(
        private readonly TemplateRegistry $templates,
        private readonly PageAnalyticsService $analytics,
        private readonly VCardService $vcard,
        private readonly LiteSpeedPurgeService $purge,
    ) {}

    public function show(Request $request, string $slug): Response
    {
        $bundle = Cache::remember("page:slug:{$slug}", now()->addMinutes(10), function () use ($slug): ?array {
            $page = Page::query()->where('slug', $slug)->first();
            if (! $page) {
                return null;
            }

            $wishes = $page->type === PageType::EVENT_INVITATION
                ? $page->submissions()
                    ->where('submission_type', SubmissionType::RSVP_WISH)
                    ->where('is_approved', true)
                    ->latest()
                    ->limit(25)
                    ->get()
                : collect();

            return ['page' => $page, 'wishes' => $wishes];
        });

        if (! $bundle || ! ($bundle['page'] instanceof Page)) {
            abort(404);
        }

        /** @var Page $page */
        $page = $bundle['page'];

        if (! $page->isPubliclyAccessible()) {
            return response()
                ->view('errors.expired-page', ['page' => $page], 200)
                ->header('X-Robots-Tag', 'noindex, nofollow')
                ->header('X-LiteSpeed-Cache-Control', 'no-cache');
        }

        $request->attributes->set('resolved_page', $page);

        $viewName = $this->templates->resolveViewName($page->type, $page->theme);

        return response()->view($viewName, [
            'page' => $page,
            'payload' => $page->payload ?? [],
            'wishes' => $bundle['wishes'],
            'isPreview' => false,
        ]);
    }

    public function vcard(string $slug): Response
    {
        $page = Page::query()->activePublic()->where('slug', $slug)->firstOrFail();

        if ($page->type !== PageType::SALES_PORTFOLIO) {
            abort(404);
        }

        $content = $this->vcard->generate($page);

        return response($content, 200, [
            'Content-Type' => 'text/vcard; charset=utf-8',
            'Content-Disposition' => 'attachment; filename="'.$page->slug.'.vcf"',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    public function downloadCv(string $slug): StreamedResponse
    {
        $page = Page::query()->activePublic()->where('slug', $slug)->firstOrFail();

        if ($page->type !== PageType::FREELANCER_CV) {
            abort(404);
        }

        $cvPath = (string) data_get($page->payload, 'profile.cv_pdf_path', '');
        if ($cvPath === '' || str_contains($cvPath, '..') || ! str_starts_with($cvPath, 'pages/') || ! Storage::disk('public')->exists($cvPath)) {
            abort(404);
        }

        return Storage::disk('public')->download($cvPath, "cv-{$page->slug}.pdf", [
            'Content-Type' => 'application/pdf',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    public function submit(StoreSubmissionRequest $request, string $slug): RedirectResponse
    {
        $page = Page::query()->activePublic()->where('slug', $slug)->firstOrFail();
        $validated = $request->validated();
        $submissionType = SubmissionType::from($validated['submission_type']);

        // Pastikan tipe form cocok dengan tipe halaman (kecuali laporan penyalahgunaan)
        if ($submissionType !== SubmissionType::PAGE_REPORT && $page->type->submissionType() !== $submissionType) {
            abort(422, 'Jenis formulir tidak sesuai dengan halaman ini.');
        }

        $ipHash = hash('sha256', ((string) $request->ip()).'|'.config('app.key'));

        $recentDuplicate = PageSubmission::query()
            ->where('page_id', $page->id)
            ->where('ip_hash', $ipHash)
            ->where('submission_type', $submissionType)
            ->where('created_at', '>=', now()->subSeconds(30))
            ->exists();

        if ($recentDuplicate) {
            return back()->withErrors(['message' => 'Anda baru saja mengirim pesan. Tunggu beberapa saat sebelum mengirim lagi.']);
        }

        PageSubmission::create([
            'page_id' => $page->id,
            'submission_type' => $submissionType,
            'sender_name' => trim($validated['sender_name']),
            'sender_contact' => isset($validated['sender_contact']) ? trim((string) $validated['sender_contact']) : null,
            'attendance_status' => $validated['attendance_status'] ?? null,
            'guest_count' => $validated['guest_count'] ?? null,
            'message' => isset($validated['message']) ? trim((string) $validated['message']) : null,
            'meta' => $validated['meta'] ?? null,
            'ip_hash' => $ipHash,
            'is_approved' => $submissionType !== SubmissionType::PAGE_REPORT,
        ]);

        if ($submissionType === SubmissionType::RSVP_WISH) {
            $this->purge->forgetPageCache($page);
        }

        $flashMessage = match ($submissionType) {
            SubmissionType::RSVP_WISH => 'Terima kasih! Konfirmasi kehadiran dan ucapan doa Anda telah tersimpan.',
            SubmissionType::LEAD_INQUIRY => 'Permintaan penawaran Anda sudah diterima. Tim kami akan segera menghubungi Anda.',
            SubmissionType::QUICK_ORDER => 'Pesanan Anda telah dicatat! Silakan lanjutkan konfirmasi via WhatsApp bila diperlukan.',
            SubmissionType::PAGE_REPORT => 'Terima kasih. Laporan Anda telah masuk ke antrean moderasi tim slira.id.',
        };

        $response = redirect()->route('public.show', $page->slug)->with('public_success', $flashMessage);

        if ($submissionType === SubmissionType::RSVP_WISH) {
            $this->purge->attachPurgeHeader($response, $page);
        }

        return $response;
    }

    public function trackView(string $slug): Response
    {
        $pageId = Page::query()->activePublic()->where('slug', $slug)->value('id');
        if ($pageId) {
            $this->analytics->incrementViews((int) $pageId);
        }

        return response()->noContent();
    }

    public function trackWaClick(string $slug): Response
    {
        $pageId = Page::query()->activePublic()->where('slug', $slug)->value('id');
        if ($pageId) {
            $this->analytics->incrementWaClicks((int) $pageId);
        }

        return response()->noContent();
    }
}
