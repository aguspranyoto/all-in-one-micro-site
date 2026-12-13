<?php

declare(strict_types=1);

namespace App\Http\Controllers\Dashboard;

use App\Enums\SubmissionType;
use App\Http\Controllers\Controller;
use App\Models\Page;
use App\Models\PageSubmission;
use App\Services\LiteSpeedPurgeService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class SubmissionManagementController extends Controller
{
    public function __construct(
        private readonly LiteSpeedPurgeService $purge,
    ) {}

    public function index(Page $page): View
    {
        Gate::authorize('view', $page);

        $submissions = $page->submissions()
            ->where('submission_type', '!=', SubmissionType::PAGE_REPORT->value)
            ->latest()
            ->paginate(20);

        return view('dashboard.pages.submissions', [
            'page' => $page,
            'submissions' => $submissions,
        ]);
    }

    public function toggleApproval(PageSubmission $submission): RedirectResponse
    {
        $submission->load('page');
        Gate::authorize('update', $submission);

        $submission->update(['is_approved' => ! $submission->is_approved]);
        $this->purge->forgetPageCache($submission->page);

        $response = back()->with('success', $submission->is_approved ? 'Ucapan ditampilkan kembali.' : 'Ucapan disembunyikan dari halaman publik.');

        return $this->purge->attachPurgeHeader($response, $submission->page);
    }

    public function destroy(PageSubmission $submission): RedirectResponse
    {
        $submission->load('page');
        Gate::authorize('delete', $submission);

        $page = $submission->page;
        $submission->delete();
        $this->purge->forgetPageCache($page);

        $response = back()->with('success', 'Data interaksi berhasil dihapus.');

        return $this->purge->attachPurgeHeader($response, $page);
    }

    public function exportCsv(Page $page): StreamedResponse
    {
        Gate::authorize('view', $page);

        $filename = "slira-{$page->slug}-submissions-".now()->format('Ymd').'.csv';

        return response()->streamDownload(function () use ($page): void {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['Tanggal', 'Tipe', 'Nama', 'Kontak', 'Kehadiran', 'Jumlah Tamu', 'Pesan', 'Status']);

            $page->submissions()
                ->where('submission_type', '!=', SubmissionType::PAGE_REPORT->value)
                ->latest()
                ->chunk(200, function ($rows) use ($out): void {
                    foreach ($rows as $row) {
                        fputcsv($out, [
                            $row->created_at?->format('Y-m-d H:i') ?? '',
                            $row->submission_type->label(),
                            $this->csvSafe((string) $row->sender_name),
                            $this->csvSafe((string) ($row->sender_contact ?? '')),
                            (string) ($row->attendance_status ?? ''),
                            (string) ($row->guest_count ?? ''),
                            $this->csvSafe((string) ($row->message ?? '')),
                            $row->is_approved ? 'Tampil' : 'Disembunyikan',
                        ]);
                    }
                });

            fclose($out);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=utf-8',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    /**
     * Cegah CSV formula injection (=, +, -, @) saat dibuka di Excel/Sheets.
     */
    private function csvSafe(string $value): string
    {
        if ($value !== '' && in_array($value[0], ['=', '+', '-', '@', "\t", "\r"], true)) {
            return "'".$value;
        }

        return $value;
    }
}
