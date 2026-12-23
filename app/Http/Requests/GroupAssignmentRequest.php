<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class GroupAssignmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'test' => ['required', 'string', 'regex:/^(topic|dtm|sertifikat|language_exam):\d+$/'],
            'due_at' => ['required', 'date', 'after:now', 'before:+1 year'],
        ];
    }

    public function attributes(): array
    {
        return [
            'test' => 'test',
            'due_at' => 'muddat',
        ];
    }
}
