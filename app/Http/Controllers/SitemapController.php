<?php

namespace App\Http\Controllers;

use Illuminate\Http\Response;

/**
 * SEO: qidiruv tizimlari (Google/Yandex) uchun sitemap. Faqat ommaviy
 * sahifalar kiritiladi — kabinet, admin va boshqa kirish talab qiladigan
 * sahifalar qasddan tashlab ketilgan (robots.txt ham ularni yopadi).
 */
class SitemapController extends Controller
{
    public function __invoke(): Response
    {
        $urls = [
            ['loc' => route('welcome'), 'changefreq' => 'daily', 'priority' => '1.0'],
            ['loc' => route('register'), 'changefreq' => 'monthly', 'priority' => '0.8'],
            ['loc' => route('login'), 'changefreq' => 'monthly', 'priority' => '0.6'],
            ['loc' => route('legal.offer'), 'changefreq' => 'yearly', 'priority' => '0.3'],
            ['loc' => route('legal.privacy'), 'changefreq' => 'yearly', 'priority' => '0.3'],
            ['loc' => route('legal.terms'), 'changefreq' => 'yearly', 'priority' => '0.3'],
        ];

        // XML sarlavhasi shablonga yozilmaydi: serverda short_open_tag yoqilgan
        // bo'lsa, kompilyatsiya qilingan Blade fayldagi "<?xml" PHP kodi deb
        // o'qilib, sahifa 500 (ParseError) qaytarardi.
        $xml = '<?xml version="1.0" encoding="UTF-8"?>'."\n"
            .view('sitemap', ['urls' => $urls, 'lastmod' => now()->toDateString()])->render();

        return response($xml, 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
    }
}
