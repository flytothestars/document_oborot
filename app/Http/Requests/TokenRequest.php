<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TokenRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'token.name' => 'required|string|max:255',
            'token.token' => 'nullable|string',
            'token.token_prefix' => 'nullable|string|max:10',
            'token.last_used_at' => 'nullable|date',
            'token.expires_at' => 'nullable|date',
            'token.is_active' => 'boolean',
            'token.permissions' => 'nullable',
            'token.rate_limit' => 'nullable|integer|min:0',
            'token.ip_restrictions' => 'nullable',
            'token.user_agent_restrictions' => 'nullable',
            'token.metadata' => 'nullable',
            'token.organization_id' => 'required',
        ];
    }
}
