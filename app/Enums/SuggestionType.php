<?php

namespace App\Enums;

/**
 * Panel ichidagi "Taklif / kamchilik" tugmasi orqali yuboriladigan xabar turi.
 */
enum SuggestionType: string
{
    case Suggestion = 'suggestion';
    case Bug = 'bug';
    case Other = 'other';

    public function label(): string
    {
        return match ($this) {
            self::Suggestion => __('Taklif'),
            self::Bug => __('Kamchilik / xato'),
            self::Other => __('Boshqa'),
        };
    }

    public function icon(): string
    {
        return match ($this) {
            self::Suggestion => 'bi-lightbulb',
            self::Bug => 'bi-bug',
            self::Other => 'bi-chat-dots',
        };
    }

    public function emoji(): string
    {
        return match ($this) {
            self::Suggestion => '💡',
            self::Bug => '🐞',
            self::Other => '💬',
        };
    }
}
