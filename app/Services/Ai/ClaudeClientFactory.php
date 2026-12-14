<?php

namespace App\Services\Ai;

/**
 * Foydalanuvchi kaliti bilan ClaudeClient yaratadi (testlarda almashtirish uchun alohida).
 */
class ClaudeClientFactory
{
    public function make(#[\SensitiveParameter] string $apiKey): ClaudeClient
    {
        return new ClaudeClient($apiKey);
    }
}
