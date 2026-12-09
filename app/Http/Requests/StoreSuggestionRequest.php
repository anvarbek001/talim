<?php

namespace App\Http\Requests;

use App\Enums\SuggestionType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreSuggestionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'type' => ['required', Rule::enum(SuggestionType::class)],
            'message' => ['required', 'string', 'min:5', 'max:2000'],
            'page_url' => ['nullable', 'string', 'max:500'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'type.required' => 'Xabar turini tanlang.',
            'message.required' => 'Xabar matnini yozing.',
            'message.min' => "Xabar kamida 5 ta belgidan iborat bo'lsin.",
            'message.max' => '2000 ta belgidan oshmasin.',
        ];
    }
}
