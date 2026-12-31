<?php

namespace App\Http\Requests;

use Closure;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreLinkRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'original_url' => [
                'bail', 'required', 'string', 'max:2048', 'url:http,https',
                function (string $attribute, mixed $value, Closure $fail) {
                    $host = strtolower((string) parse_url($value, PHP_URL_HOST));
                    $own = strtolower((string) parse_url(config('app.url'), PHP_URL_HOST));

                    if ($host === $own) {
                        $fail('URL_OWN_DOMAIN');
                    }
                },
            ],
            'alias' => [
                'bail', 'nullable', 'string', 'min:3', 'max:30',
                'regex:/^[A-Za-z0-9_-]+$/D',
                function (string $attribute, mixed $value, Closure $fail) {
                    $forbidden = ['links', 'qr', 'qr-generator', 'login', 'logout',
                        'auth', 'dashboard', 'admin', 'livewire'];

                    if (in_array(strtolower($value), $forbidden, true)) {
                        $fail('ALIAS_FORBIDDEN');
                    }
                },
                Rule::unique('links', 'code'),
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'original_url.required' => 'URL_REQUIRED',
            'original_url.string' => 'URL_INVALID',
            'original_url.url' => 'URL_INVALID',
            'original_url.max' => 'URL_TOO_LONG',
            'alias.string' => 'ALIAS_INVALID_FORMAT',
            'alias.regex' => 'ALIAS_INVALID_FORMAT',
            'alias.min' => 'ALIAS_TOO_SHORT',
            'alias.max' => 'ALIAS_TOO_LONG',
            'alias.unique' => 'ALIAS_TAKEN',
        ];
    }
}