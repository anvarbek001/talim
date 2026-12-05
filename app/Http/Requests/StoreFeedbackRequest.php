<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreFeedbackRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * `website` — botlar uchun yashirin tuzoq (honeypot): odam uni ko'rmaydi
     * va bo'sh qoldiradi.
     *
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'min:2', 'max:100'],
            'role' => ['nullable', 'string', 'max:100'],
            'rating' => ['required', 'integer', 'between:1,5'],
            'message' => ['required', 'string', 'min:10', 'max:1000'],
            'website' => ['prohibited'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Ismingizni kiriting.',
            'name.min' => "Ism kamida 2 ta harfdan iborat bo'lsin.",
            'rating.required' => 'Bahoni tanlang.',
            'rating.between' => "Baho 1 dan 5 gacha bo'lishi kerak.",
            'message.required' => 'Fikringizni yozing.',
            'message.min' => "Fikr kamida 10 ta belgidan iborat bo'lsin.",
            'message.max' => 'Fikr 1000 ta belgidan oshmasin.',
        ];
    }
}
