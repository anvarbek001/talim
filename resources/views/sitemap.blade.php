{{-- XML sarlavhasi PHP satri sifatida chiqariladi: serverda short_open_tag
     yoqilgan bo'lsa, shablondagi to'g'ridan-to'g'ri "<?xml" PHP kodi deb
     o'qilib, sahifa 500 xato berardi. --}}
{!! '<?xml version="1.0" encoding="UTF-8"?>' !!}
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
@foreach ($urls as $url)
    <url>
        <loc>{{ $url['loc'] }}</loc>
        <lastmod>{{ $lastmod }}</lastmod>
        <changefreq>{{ $url['changefreq'] }}</changefreq>
        <priority>{{ $url['priority'] }}</priority>
    </url>
@endforeach
</urlset>
