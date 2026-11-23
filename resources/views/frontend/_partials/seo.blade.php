@php
    $siteName = trim($settings['site_name'] ?? 'SMP Islam Nurul Ulum Kemiri');
    $siteUrl = rtrim(url('/'), '/');
    $cleanText = function ($text, $limit = 160) {
        $plain = html_entity_decode(strip_tags((string) $text), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $plain = trim(preg_replace('/\s+/', ' ', $plain));
        return \Illuminate\Support\Str::limit($plain, $limit, '...');
    };

    $seoData = isset($seo) && is_array($seo) ? $seo : [];

    $seoTitle = $seoData['title'] ?? ($title ?? $siteName . ' — Pendidikan Berkualitas & Berakhlakul Karimah');
    $defaultDesc = !empty($settings['description_sort'])
        ? $cleanText($settings['description_sort'], 160)
        : $siteName . ' — Memberikan pendidikan terbaik, berkarakter Islami, dan lingkungan belajar kondusif di Kemiri, Malo, Bojonegoro.';
    $seoDescription = !empty($seoData['description']) ? $cleanText($seoData['description'], 160) : $defaultDesc;
    $seoKeywords = $seoData['keywords'] ?? 'smp islam nurul ulum kemiri, smp nu kemiri, sekolah islam bojonegoro, smp malo bojonegoro, ppdb smp islam nurul ulum, pendidikan islam menengah';
    $seoAuthor = $seoData['author'] ?? $siteName;
    $seoType = $seoData['type'] ?? 'website';
    $seoRobots = $seoData['robots'] ?? 'index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1';

    // Clean canonical URL (keep valid pagination page > 1, strip tracking query strings)
    $pageNum = (int) request()->query('page', 1);
    $defaultCanonical = url()->current() . ($pageNum > 1 ? '?page=' . $pageNum : '');
    $seoCanonical = $seoData['canonical'] ?? $defaultCanonical;

    // Default OG image (dynamic hero image from Settings with local default fallback)
    $defaultOgImage = !empty($settings['hero_bg_image'])
        ? $settings['hero_bg_image']
        : asset('frontend/img/hero-campus-apple.jpg');
    $seoImage = !empty($seoData['image']) ? $seoData['image'] : $defaultOgImage;
    if (!\Illuminate\Support\Str::startsWith($seoImage, ['http://', 'https://'])) {
        $seoImage = url($seoImage);
    }
    $seoImageAlt = $seoData['image_alt'] ?? $seoTitle;

    // Social profiles for Organization sameAs
    $sameAs = array_values(array_filter([
        $settings['facebook'] ?? null,
        $settings['instagram'] ?? null,
        $settings['tiktok'] ?? null,
        $settings['youtube'] ?? null,
    ], fn ($u) => !empty($u) && \Illuminate\Support\Str::startsWith($u, ['http://', 'https://'])));

    $schoolAddress = $cleanText($settings['address'] ?? 'Jl. Desa Kemiri No. 100, Kemiri, Kec. Malo, Kab. Bojonegoro, Jawa Timur', 200);
    $schoolLogo = asset('frontend/img/logo_smp.png');

    // Build JSON-LD @graph
    $graph = [
        [
            '@type' => 'School',
            '@id' => $siteUrl . '/#organization',
            'name' => $siteName,
            'alternateName' => 'SMP NU Kemiri',
            'url' => $siteUrl,
            'logo' => [
                '@type' => 'ImageObject',
                'url' => $schoolLogo,
            ],
            'image' => $defaultOgImage,
            'description' => $defaultDesc,
            'email' => !empty($settings['email']) ? $settings['email'] : 'smpislamnurululumkemiri@gmail.com',
            'telephone' => !empty($settings['phone']) ? $settings['phone'] : '0822-4488-2978',
            'address' => [
                '@type' => 'PostalAddress',
                'streetAddress' => $schoolAddress,
                'addressLocality' => 'Malo, Bojonegoro',
                'addressRegion' => 'Jawa Timur',
                'addressCountry' => 'ID',
            ],
            'sameAs' => $sameAs,
        ],
        [
            '@type' => 'WebSite',
            '@id' => $siteUrl . '/#website',
            'url' => $siteUrl,
            'name' => $siteName,
            'description' => $defaultDesc,
            'inLanguage' => 'id-ID',
            'publisher' => ['@id' => $siteUrl . '/#organization'],
            'potentialAction' => [
                '@type' => 'SearchAction',
                'target' => [
                    '@type' => 'EntryPoint',
                    'urlTemplate' => route('blogs') . '?search={search_term_string}',
                ],
                'query-input' => 'required name=search_term_string',
            ],
        ],
    ];

    // BreadcrumbList Schema (when provided)
    $breadcrumbId = null;
    if (!empty($seoData['breadcrumbs']) && is_array($seoData['breadcrumbs'])) {
        $breadcrumbId = $seoCanonical . '#breadcrumb';
        $items = [];
        foreach ($seoData['breadcrumbs'] as $idx => $crumb) {
            $item = [
                '@type' => 'ListItem',
                'position' => $idx + 1,
                'name' => $crumb['name'],
            ];
            if (!empty($crumb['url'])) {
                $item['item'] = $crumb['url'];
            }
            $items[] = $item;
        }
        $graph[] = [
            '@type' => 'BreadcrumbList',
            '@id' => $breadcrumbId,
            'itemListElement' => $items,
        ];
    }

    // WebPage Schema
    $webPageNode = [
        '@type' => $seoData['webpage_type'] ?? 'WebPage',
        '@id' => $seoCanonical . '#webpage',
        'url' => $seoCanonical,
        'name' => $seoTitle,
        'description' => $seoDescription,
        'inLanguage' => 'id-ID',
        'isPartOf' => ['@id' => $siteUrl . '/#website'],
        'about' => ['@id' => $siteUrl . '/#organization'],
        'primaryImageOfPage' => [
            '@type' => 'ImageObject',
            'url' => $seoImage,
        ],
    ];
    if ($breadcrumbId) {
        $webPageNode['breadcrumb'] = ['@id' => $breadcrumbId];
    }
    $graph[] = $webPageNode;

    // Optional Extra Page-Specific Schema(s) (NewsArticle, Event, Person, FAQPage, etc.)
    if (!empty($seoData['schema']) && is_array($seoData['schema'])) {
        if (isset($seoData['schema']['@type'])) {
            $graph[] = $seoData['schema'];
        } else {
            foreach ($seoData['schema'] as $node) {
                if (is_array($node)) {
                    $graph[] = $node;
                }
            }
        }
    }

    $jsonLdPayload = [
        '@context' => 'https://schema.org',
        '@graph' => $graph,
    ];
@endphp

    <title>{{ $seoTitle }}</title>
    <meta name="description" content="{{ $seoDescription }}">
    <meta name="keywords" content="{{ $seoKeywords }}">
    <meta name="author" content="{{ $seoAuthor }}">
    <meta name="robots" content="{{ $seoRobots }}">
    <meta name="googlebot" content="{{ $seoRobots }}">
    <meta name="language" content="Indonesian">
    <meta name="geo.region" content="ID-JI">
    <meta name="geo.placename" content="Kemiri, Malo, Bojonegoro">

    <!-- Canonical, Hreflang & Sitemap Discovery -->
    <link rel="canonical" href="{{ $seoCanonical }}">
    <link rel="alternate" hreflang="id-ID" href="{{ $seoCanonical }}">
    <link rel="alternate" hreflang="x-default" href="{{ $seoCanonical }}">
    <link rel="sitemap" type="application/xml" title="Sitemap" href="{{ route('sitemap') }}">

    @if(!empty($seoData['prev_url']))
        <link rel="prev" href="{{ $seoData['prev_url'] }}">
    @endif
    @if(!empty($seoData['next_url']))
        <link rel="next" href="{{ $seoData['next_url'] }}">
    @endif

    <!-- Open Graph / Facebook / WhatsApp -->
    <meta property="og:locale" content="id_ID">
    <meta property="og:type" content="{{ $seoType }}">
    <meta property="og:site_name" content="{{ $siteName }}">
    <meta property="og:url" content="{{ $seoCanonical }}">
    <meta property="og:title" content="{{ $seoTitle }}">
    <meta property="og:description" content="{{ $seoDescription }}">
    <meta property="og:image" content="{{ $seoImage }}">
    <meta property="og:image:alt" content="{{ $seoImageAlt }}">

    @if($seoType === 'article')
        @if(!empty($seoData['published_time']))
            <meta property="article:published_time" content="{{ $seoData['published_time'] }}">
        @endif
        @if(!empty($seoData['modified_time']))
            <meta property="article:modified_time" content="{{ $seoData['modified_time'] }}">
        @endif
        @if(!empty($seoData['section']))
            <meta property="article:section" content="{{ $seoData['section'] }}">
        @endif
        <meta property="article:author" content="{{ $seoAuthor }}">
    @endif

    <!-- Twitter / X Card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:url" content="{{ $seoCanonical }}">
    <meta name="twitter:title" content="{{ $seoTitle }}">
    <meta name="twitter:description" content="{{ $seoDescription }}">
    <meta name="twitter:image" content="{{ $seoImage }}">
    <meta name="twitter:image:alt" content="{{ $seoImageAlt }}">

    <!-- Structured Data (Schema.org JSON-LD) -->
    <script type="application/ld+json">{!! json_encode($jsonLdPayload, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
