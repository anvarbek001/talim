<?php

namespace App\Http\Controllers;

use App\Models\Lesson;
use App\Services\PublicCatalogService;
use Illuminate\Http\Response;

/**
 * SEO: qidiruv tizimlari (Google/Yandex) uchun sitemap. Faqat ommaviy
 * sahifalar kiritiladi — kabinet, admin va boshqa kirish talab qiladigan
 * sahifalar qasddan tashlab ketilgan (robots.txt ham ularni yopadi).
 * Ikki tilli sahifalar uchun o'zbekcha va ruscha (/ru) manzil alohida yoziladi.
 */
class SitemapController extends Controller
{
    public function __invoke(PublicCatalogService $catalog): Response
    {
        $urls = [
            ...$this->bilingual('welcome', [], 'daily', '1.0'),
            ...$this->bilingual('catalog.index', [], 'daily', '0.9'),
            ...$this->bilingual('pricing', [], 'monthly', '0.7'),
            ...$this->bilingual('dtm-trial', [], 'weekly', '0.8'),
            ['loc' => route('register'), 'changefreq' => 'monthly', 'priority' => '0.6'],
            ['loc' => route('login'), 'changefreq' => 'monthly', 'priority' => '0.4'],
            ['loc' => route('legal.offer'), 'changefreq' => 'yearly', 'priority' => '0.3'],
            ['loc' => route('legal.privacy'), 'changefreq' => 'yearly', 'priority' => '0.3'],
            ['loc' => route('legal.terms'), 'changefreq' => 'yearly', 'priority' => '0.3'],
        ];

        foreach ($catalog->sciences()['active'] as $science) {
            array_push($urls, ...$this->bilingual('catalog.science', $science->slug(), 'weekly', '0.8'));
        }

        foreach ($catalog->publicTeachers() as $teacher) {
            array_push($urls, ...$this->bilingual('catalog.teacher', $teacher->publicSlug(), 'weekly', '0.7'));
        }

        if ($catalog->lessonsEnabled()) {
            Lesson::query()->select(['id', 'title', 'science_id'])->orderBy('id')->chunk(500, function ($lessons) use (&$urls): void {
                foreach ($lessons as $lesson) {
                    array_push($urls, ...$this->bilingual('catalog.lesson', $lesson->publicSlug(), 'monthly', '0.6'));
                }
            });
        }

        // XML sarlavhasi shablonga yozilmaydi: serverda short_open_tag yoqilgan
        // bo'lsa, kompilyatsiya qilingan Blade fayldagi "<?xml" PHP kodi deb
        // o'qilib, sahifa 500 (ParseError) qaytarardi.
        $xml = '<?xml version="1.0" encoding="UTF-8"?>'."\n"
            .view('sitemap', ['urls' => $urls, 'lastmod' => now()->toDateString()])->render();

        return response($xml, 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
    }

    /**
     * @param  mixed  $parameters
     * @return list<array{loc: string, changefreq: string, priority: string}>
     */
    protected function bilingual(string $name, $parameters, string $changefreq, string $priority): array
    {
        return [
            ['loc' => route($name, $parameters), 'changefreq' => $changefreq, 'priority' => $priority],
            ['loc' => route('ru.'.$name, $parameters), 'changefreq' => $changefreq, 'priority' => $priority],
        ];
    }
}
