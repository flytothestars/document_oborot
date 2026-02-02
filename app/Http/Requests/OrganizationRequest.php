<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class OrganizationRequest extends FormRequest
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
            'organization.name' => 'required|string|max:255',
            'organization.representative_fio' => 'required|string|max:255',
            'organization.phone' => 'required|string|max:20',
            'organization.email' => 'required|email|max:255',
        ];
    }
}
