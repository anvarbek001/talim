<?php

namespace App\Contracts;

/**
 * Qidiruv indeksiga (search_words) tushadigan model.
 */
interface Searchable
{
    /**
     * Qidiriladigan ustunlar va ularning ahamiyati (katta son — muhimroq).
     *
     * @return array<string, int>
     */
    public function searchableColumns(): array;
}
