<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Page;

class VCardService
{
    public function generate(Page $page): string
    {
        $profile = (array) data_get($page->payload, 'profile', []);
        $fullName = $this->escape((string) ($profile['full_name'] ?? $page->title));
        $jobTitle = $this->escape((string) ($profile['job_title'] ?? ''));
        $company = $this->escape((string) ($profile['company'] ?? ''));
        $phone = preg_replace('/\D+/', '', (string) ($profile['whatsapp'] ?? ''));
        $email = $this->escape((string) ($profile['email'] ?? ''));
        $location = $this->escape((string) ($profile['location'] ?? ''));
        $url = $page->publicUrl();

        $lines = [
            'BEGIN:VCARD',
            'VERSION:3.0',
            "FN:{$fullName}",
            "N:{$fullName};;;;",
        ];

        if ($company !== '') {
            $lines[] = "ORG:{$company}";
        }
        if ($jobTitle !== '') {
            $lines[] = "TITLE:{$jobTitle}";
        }
        if ($phone !== '') {
            $lines[] = "TEL;TYPE=CELL,VOICE:+{$phone}";
        }
        if ($email !== '') {
            $lines[] = "EMAIL;TYPE=INTERNET:{$email}";
        }
        if ($location !== '') {
            $lines[] = "ADR;TYPE=WORK:;;{$location};;;;";
        }

        $lines[] = "URL:{$url}";
        $lines[] = 'NOTE:Disimpan dari '.$url;
        $lines[] = 'END:VCARD';

        return implode("\r\n", $lines)."\r\n";
    }

    private function escape(string $value): string
    {
        return str_replace(
            ["\\", "\r\n", "\r", "\n", ';', ','],
            ['\\\\', '\\n', '\\n', '\\n', '\\;', '\\,'],
            trim($value)
        );
    }
}
