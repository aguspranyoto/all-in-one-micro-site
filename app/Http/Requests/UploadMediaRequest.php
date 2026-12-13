<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UploadMediaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null && ! $this->user()->is_suspended;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $kind = (string) $this->input('kind', 'image');

        $fileRules = $kind === 'pdf'
            ? ['required', 'file', 'mimes:pdf', 'mimetypes:application/pdf', 'max:2048']
            : [
                'required',
                'file',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'mimetypes:image/jpeg,image/png,image/webp',
                'max:5120',
                'dimensions:max_width=6000,max_height=6000',
            ];

        return [
            'kind' => ['nullable', 'string', Rule::in(['image', 'pdf'])],
            'page_id' => ['nullable', 'integer', 'exists:pages,id'],
            'file' => $fileRules,
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'file.mimes' => 'Format file tidak didukung. Gunakan JPG, PNG, atau WebP untuk gambar (SVG dilarang), atau PDF untuk CV.',
            'file.mimetypes' => 'Tipe MIME file ditolak demi keamanan.',
            'file.max' => 'Ukuran file melebihi batas yang diizinkan.',
            'file.dimensions' => 'Resolusi gambar maksimal 6000×6000 piksel.',
        ];
    }
}
