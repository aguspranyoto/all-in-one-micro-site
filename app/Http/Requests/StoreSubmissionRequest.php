<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Enums\SubmissionType;
use App\Rules\NoBannedWords;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;
use Throwable;

class StoreSubmissionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $type = (string) $this->input('submission_type', '');
        $requiresContact = in_array($type, [SubmissionType::LEAD_INQUIRY->value, SubmissionType::QUICK_ORDER->value], true);

        return [
            'submission_type' => ['required', 'string', Rule::in(array_map(static fn (SubmissionType $t): string => $t->value, SubmissionType::cases()))],
            'sender_name' => ['required', 'string', 'min:2', 'max:100', new NoBannedWords],
            'sender_contact' => [$requiresContact ? 'required' : 'nullable', 'string', 'max:60'],
            'attendance_status' => [
                $type === SubmissionType::RSVP_WISH->value ? 'required' : 'nullable',
                'string',
                Rule::in(['hadir', 'tidak_hadir', 'ragu']),
            ],
            'guest_count' => ['nullable', 'integer', 'min:0', 'max:10'],
            'message' => [
                in_array($type, [SubmissionType::RSVP_WISH->value, SubmissionType::PAGE_REPORT->value], true) ? 'required' : 'nullable',
                'string',
                'max:500',
                new NoBannedWords,
            ],
            'meta' => ['nullable', 'array'],
            'meta.product_name' => ['nullable', 'string', 'max:140', new NoBannedWords],
            'meta.package_id' => ['nullable', 'string', 'max:60'],
            'meta.package_name' => ['nullable', 'string', 'max:140', new NoBannedWords],
            'meta.quantity' => ['nullable', 'integer', 'min:1', 'max:50'],
            'meta.city' => ['nullable', 'string', 'max:100', new NoBannedWords],
            'website_url' => ['nullable', 'string', 'max:0'],
            'form_rendered_at' => ['required', 'string'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'website_url.max' => 'Permintaan ditolak oleh sistem anti-spam.',
            'sender_name.required' => 'Nama wajib diisi.',
            'sender_contact.required' => 'Nomor WhatsApp atau kontak wajib diisi.',
            'attendance_status.required' => 'Pilih status kehadiran Anda.',
            'message.required' => 'Pesan atau ucapan wajib diisi.',
        ];
    }

    public function after(): array
    {
        return [
            function (Validator $validator): void {
                // Timestamp guard (min 2 detik sejak form dirender, maks 24 jam)
                $token = (string) $this->input('form_rendered_at', '');
                if ($token !== '') {
                    try {
                        $renderedAt = (int) decrypt($token);
                        $elapsed = now()->timestamp - $renderedAt;
                        if ($elapsed < 2 || $elapsed > 86400) {
                            $validator->errors()->add('form_rendered_at', 'Pengiriman terlalu cepat atau sesi formulir kedaluwarsa. Muat ulang halaman lalu coba kembali.');
                        }
                    } catch (Throwable) {
                        $validator->errors()->add('form_rendered_at', 'Token formulir tidak valid. Muat ulang halaman lalu coba kembali.');
                    }
                }

                // Tolak tautan / domain apa pun pada ucapan publik RSVP
                if ($this->input('submission_type') === SubmissionType::RSVP_WISH->value) {
                    $message = (string) $this->input('message', '');
                    if (preg_match('/(https?:\/\/|www\.|\b[a-z0-9-]+\.(com|id|net|org|xyz|info|site|online|co\.id|my\.id|vip|bet)\b)/iu', $message) === 1) {
                        $validator->errors()->add('message', 'Ucapan buku tamu tidak diperbolehkan memuat tautan atau nama domain.');
                    }
                }
            },
        ];
    }
}
