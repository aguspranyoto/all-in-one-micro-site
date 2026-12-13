<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Enums\PaymentStatus;
use App\Enums\SubmissionType;
use App\Models\Page;
use App\Models\PageAnalytic;
use App\Models\PageSubmission;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Database\Seeder;

class SampleAnalyticsAndSubmissionsSeeder extends Seeder
{
    public function run(): void
    {
        if (! app()->environment(['local', 'testing'])) {
            return;
        }

        $pages = Page::query()->get()->keyBy('slug');

        foreach ($pages as $index => $page) {
            for ($day = 13; $day >= 0; $day--) {
                $date = now()->subDays($day)->toDateString();
                $baseViews = 18 + (($day * 7 + $page->id * 11) % 65);
                $baseWa = max(1, (int) round($baseViews * 0.18));

                PageAnalytic::query()->updateOrCreate(
                    ['page_id' => $page->id, 'date' => $date],
                    ['views_count' => $baseViews, 'wa_clicks_count' => $baseWa]
                );
            }
        }

        if ($invitation = $pages->get('romeo-juliet')) {
            $wishes = [
                ['sender_name' => 'Dimas & Nadia', 'attendance_status' => 'hadir', 'guest_count' => 2, 'message' => 'Barakallahu lakuma! Semoga menjadi keluarga sakinah, mawaddah, warahmah sampai akhir hayat.'],
                ['sender_name' => 'Pak Hendro (Kantor)', 'attendance_status' => 'hadir', 'guest_count' => 2, 'message' => 'Selamat menempuh hidup baru Romeo & Juliet. InsyaAllah hadir di sesi resepsi.'],
                ['sender_name' => 'Ayu Lestari', 'attendance_status' => 'ragu', 'guest_count' => 1, 'message' => 'Doa terbaik untuk kalian berdua! Semoga lancar acaranya dari akad hingga resepsi.'],
                ['sender_name' => 'Raka Pratama', 'attendance_status' => 'hadir', 'guest_count' => 1, 'message' => 'Akhirnya sah juga! Bahagia selalu bro Romeo & Juliet.'],
                ['sender_name' => 'Tante Dewi Bandung', 'attendance_status' => 'tidak_hadir', 'guest_count' => 0, 'message' => 'Mohon maaf belum bisa hadir langsung karena dinas luar kota, doa terbaik selalu menyertai.'],
            ];

            foreach ($wishes as $wish) {
                PageSubmission::query()->firstOrCreate(
                    [
                        'page_id' => $invitation->id,
                        'submission_type' => SubmissionType::RSVP_WISH,
                        'sender_name' => $wish['sender_name'],
                    ],
                    [
                        'attendance_status' => $wish['attendance_status'],
                        'guest_count' => $wish['guest_count'],
                        'message' => $wish['message'],
                        'is_approved' => true,
                    ]
                );
            }
        }

        if ($sales = $pages->get('budi-toyota')) {
            $leads = [
                ['sender_name' => 'Hendra Gunawan', 'sender_contact' => '6281211122233', 'message' => 'Mohon info TDP ringan Avanza G CVT untuk domisili Depok.', 'meta' => ['product_name' => 'All New Avanza 1.5 G CVT']],
                ['sender_name' => 'Maya Safitri', 'sender_contact' => '6281344455566', 'message' => 'Bisa jadwalkan test drive Innova Zenix Hybrid akhir pekan ini?', 'meta' => ['product_name' => 'Innova Zenix Hybrid 2.0 V']],
                ['sender_name' => 'Fajar Nugroho', 'sender_contact' => '6281577788899', 'message' => 'Minta simulasi kredit tenor 48 bulan DP 25%.', 'meta' => ['product_name' => 'Raize 1.0T GR Sport CVT']],
            ];

            foreach ($leads as $lead) {
                PageSubmission::query()->firstOrCreate(
                    [
                        'page_id' => $sales->id,
                        'submission_type' => SubmissionType::LEAD_INQUIRY,
                        'sender_name' => $lead['sender_name'],
                    ],
                    [
                        'sender_contact' => $lead['sender_contact'],
                        'message' => $lead['message'],
                        'meta' => $lead['meta'],
                        'is_approved' => true,
                    ]
                );
            }
        }

        $demoUser = User::query()->where('email', 'demo@slira.id')->first();
        $resellerUser = User::query()->where('email', 'agency@slira.id')->first();

        if ($demoUser && $sales) {
            Transaction::query()->updateOrCreate(
                ['payment_gateway_ref' => 'SLIRA-DEMO-PRO-001'],
                [
                    'user_id' => $demoUser->id,
                    'page_id' => $sales->id,
                    'plan_type' => 'pro_yearly',
                    'amount' => 299000,
                    'payment_status' => PaymentStatus::PAID,
                    'payment_gateway' => 'midtrans',
                    'paid_at' => now()->subDays(5),
                    'meta' => ['payment_method' => 'qris', 'channel' => 'gopay', 'verified_signature' => true],
                ]
            );
        }

        if ($resellerUser) {
            Transaction::query()->updateOrCreate(
                ['payment_gateway_ref' => 'SLIRA-DEMO-RES-001'],
                [
                    'user_id' => $resellerUser->id,
                    'page_id' => null,
                    'plan_type' => 'reseller_10',
                    'amount' => 290000,
                    'payment_status' => PaymentStatus::PAID,
                    'payment_gateway' => 'midtrans',
                    'paid_at' => now()->subDays(2),
                    'meta' => ['payment_method' => 'bank_transfer', 'channel' => 'bca', 'verified_signature' => true],
                ]
            );
        }
    }
}
