<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UploadDocumentRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true; // Авторизация будет проверяться через middleware
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'full_name' => 'required|string|max:255',
            'iin' => 'required|string|size:12|regex:/^[0-9]+$/|unique:documents,iin',
            'phone_number' => 'required|string|max:20',
            'title' => 'required|string|max:255',
            'file' => 'required|file|mimes:pdf,doc,docx,jpg,jpeg,png|max:10240', // 10MB max
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'full_name.required' => 'ФИО обязательно для заполнения',
            'full_name.string' => 'ФИО должно быть строкой',
            'full_name.max' => 'ФИО не должно превышать 255 символов',

            'iin.required' => 'ИИН обязателен для заполнения',
            'iin.string' => 'ИИН должен быть строкой',
            'iin.size' => 'ИИН должен содержать 12 цифр',
            'iin.regex' => 'ИИН должен содержать только цифры',
            'iin.unique' => 'ИИН уже используется',

            'phone_number.required' => 'Номер телефона обязателен для заполнения',
            'phone_number.string' => 'Номер телефона должен быть строкой',
            'phone_number.max' => 'Номер телефона не должен превышать 20 символов',

            'title.required' => 'Название обязательно для заполнения',
            'title.string' => 'Название должно быть строкой',
            'title.max' => 'Название не должно превышать 255 символов',

            'file.required' => 'Файл обязателен для загрузки',
            'file.file' => 'Необходимо загрузить файл',
            'file.mimes' => 'Файл должен быть в формате: pdf, doc, docx, jpg, jpeg, png',
            'file.max' => 'Размер файла не должен превышать 10MB',
        ];
    }

    /**
     * Get custom attributes for validator errors.
     *
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'full_name' => 'ФИО',
            'iin' => 'ИИН',
            'phone_number' => 'номер телефона',
            'title' => 'название',
            'file' => 'файл',
        ];
    }
}