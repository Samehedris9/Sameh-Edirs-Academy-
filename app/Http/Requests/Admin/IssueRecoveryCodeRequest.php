<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class IssueRecoveryCodeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasPermission('users.update') ?? false;
    }

    public function rules(): array
    {
        return [
            'ttl_minutes' => ['sometimes', 'integer', 'min:5', 'max:1440'],
            'reason' => ['sometimes', 'nullable', 'string', 'max:500'],
        ];
    }
}
