<?php

namespace App\Models\Concerns;

/**
 * Rasmli test savollari uchun — `image` ustunidagi yo'lni ommaviy URL'ga aylantiradi.
 *
 * asset() joriy so'rov manzilidan foydalanadi, shuning uchun sayt pastki papkada
 * (masalan localhost/talim/public) ishlaganda ham to'g'ri manzil chiqadi.
 */
trait HasQuestionImage
{
    public function imageUrl(): ?string
    {
        return $this->image ? asset('storage/'.$this->image) : null;
    }
}
