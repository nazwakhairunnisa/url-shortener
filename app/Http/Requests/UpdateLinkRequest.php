<?php

namespace App\Http\Requests;

class UpdateLinkRequest extends StoreLinkRequest
{
    public function rules(): array
    {
        return [
            'original_url' => parent::rules()['original_url'],
            'is_active' => ['required', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return parent::messages() + [
            'is_active.required' => 'IS_ACTIVE_REQUIRED',
            'is_active.boolean' => 'IS_ACTIVE_INVALID',
        ];
    }
}