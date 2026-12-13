<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CheckoutRequest extends FormRequest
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
        $packages = array_keys((array) config('plans.packages', []));
        $planType = (string) $this->input('plan_type', '');
        $requiresPage = (bool) config("plans.packages.{$planType}.requires_page", false);

        return [
            'plan_type' => ['required', 'string', Rule::in($packages)],
            'page_id' => [
                $requiresPage ? 'required' : 'nullable',
                'integer',
                Rule::exists('pages', 'id')->where('user_id', $this->user()?->id),
            ],
        ];
    }
}
