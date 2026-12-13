<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\SubmissionType;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'page_id',
    'submission_type',
    'sender_name',
    'sender_contact',
    'attendance_status',
    'guest_count',
    'message',
    'meta',
    'ip_hash',
    'is_approved',
])]
class PageSubmission extends Model
{
    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'submission_type' => SubmissionType::class,
            'guest_count' => 'integer',
            'meta' => 'array',
            'is_approved' => 'boolean',
        ];
    }

    public function page(): BelongsTo
    {
        return $this->belongsTo(Page::class);
    }
}
