{!! '<' . '?xml version="1.0" encoding="UTF-8"?' . '>' !!}
{!! '<' . '?xml-stylesheet type="text/xsl" href="' . asset('sitemap.xsl') . '"?' . '>' !!}
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9"
        xmlns:image="http://www.google.com/schemas/sitemap-image/1.1">
    <!-- Halaman Utama & Statis -->
    <url>
        <loc>{{ route('home-dashboard') }}</loc>
        <lastmod>{{ $latestOverall->copy()->tz('UTC')->toAtomString() }}</lastmod>
        <changefreq>daily</changefreq>
        <priority>1.0</priority>
        <image:image>
            <image:loc>{{ $settings['hero_bg_image'] ?? asset('frontend/img/hero-campus-apple.jpg') }}</image:loc>
            <image:title>{{ $settings['site_name'] ?? 'SMP Islam Nurul Ulum Kemiri' }}</image:title>
        </image:image>
    </url>
    <url>
        <loc>{{ route('ppdb') }}</loc>
        <lastmod>{{ $latestPpdbDate->copy()->tz('UTC')->toAtomString() }}</lastmod>
        <changefreq>weekly</changefreq>
        <priority>0.95</priority>
    </url>
    <url>
        <loc>{{ route('blogs') }}</loc>
        <lastmod>{{ $latestBlogDate->copy()->tz('UTC')->toAtomString() }}</lastmod>
        <changefreq>daily</changefreq>
        <priority>0.9</priority>
    </url>
    <url>
        <loc>{{ route('events') }}</loc>
        <lastmod>{{ $latestEventDate->copy()->tz('UTC')->toAtomString() }}</lastmod>
        <changefreq>weekly</changefreq>
        <priority>0.9</priority>
    </url>
    <url>
        <loc>{{ route('about-us') }}</loc>
        <lastmod>{{ $latestOverall->copy()->tz('UTC')->toAtomString() }}</lastmod>
        <changefreq>monthly</changefreq>
        <priority>0.85</priority>
    </url>
    <url>
        <loc>{{ route('profileSchool') }}</loc>
        <lastmod>{{ $latestOverall->copy()->tz('UTC')->toAtomString() }}</lastmod>
        <changefreq>monthly</changefreq>
        <priority>0.85</priority>
    </url>
    <url>
        <loc>{{ route('visionMission') }}</loc>
        <lastmod>{{ $latestOverall->copy()->tz('UTC')->toAtomString() }}</lastmod>
        <changefreq>monthly</changefreq>
        <priority>0.8</priority>
    </url>
    <url>
        <loc>{{ route('teacherandstaff') }}</loc>
        <lastmod>{{ $latestTeacherDate->copy()->tz('UTC')->toAtomString() }}</lastmod>
        <changefreq>weekly</changefreq>
        <priority>0.8</priority>
    </url>
    @if(!empty($headmaster))
        @php
            $hmDate = \Illuminate\Support\Carbon::parse($headmaster->updated_at ?? $headmaster->created_at ?? now());
        @endphp
        <url>
            <loc>{{ route('headmaster', $headmaster->name) }}</loc>
            <lastmod>{{ $hmDate->copy()->tz('UTC')->toAtomString() }}</lastmod>
            <changefreq>monthly</changefreq>
            <priority>0.75</priority>
            @if(!empty($headmaster->image))
                <image:image>
                    <image:loc>{{ asset('storage/' . $headmaster->image) }}</image:loc>
                    <image:title>{{ $headmaster->name }}</image:title>
                </image:image>
            @endif
        </url>
    @endif
    <url>
        <loc>{{ route('contact-us') }}</loc>
        <lastmod>{{ $latestOverall->copy()->tz('UTC')->toAtomString() }}</lastmod>
        <changefreq>monthly</changefreq>
        <priority>0.8</priority>
    </url>

    <!-- Berita & Artikel Terpublikasi -->
    @foreach ($blogs as $blog)
        @php
            $blogDate = \Illuminate\Support\Carbon::parse($blog->updated_at ?? $blog->created_at ?? now());
        @endphp
        <url>
            <loc>{{ route('blogs-detail', $blog->slug) }}</loc>
            <lastmod>{{ $blogDate->copy()->tz('UTC')->toAtomString() }}</lastmod>
            <changefreq>weekly</changefreq>
            <priority>0.8</priority>
            @if(!empty($blog->image))
                <image:image>
                    <image:loc>{{ \Illuminate\Support\Str::startsWith($blog->image, ['http://', 'https://']) ? $blog->image : asset('storage/' . $blog->image) }}</image:loc>
                    <image:title>{{ $blog->title }}</image:title>
                </image:image>
            @endif
        </url>
    @endforeach

    <!-- Agenda & Event Sekolah -->
    @foreach ($events as $event)
        @php
            $eventDate = \Illuminate\Support\Carbon::parse($event->updated_at ?? $event->created_at ?? now());
        @endphp
        <url>
            <loc>{{ route('events-detail', $event->slug) }}</loc>
            <lastmod>{{ $eventDate->copy()->tz('UTC')->toAtomString() }}</lastmod>
            <changefreq>weekly</changefreq>
            <priority>0.75</priority>
            @if(!empty($event->image))
                <image:image>
                    <image:loc>{{ \Illuminate\Support\Str::startsWith($event->image, ['http://', 'https://']) ? $event->image : asset('storage/' . $event->image) }}</image:loc>
                    <image:title>{{ $event->event_name }}</image:title>
                </image:image>
            @endif
        </url>
    @endforeach
</urlset>
