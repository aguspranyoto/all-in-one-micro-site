@props([
    'page' => null,
    'schema' => null,
])

@php
    $graph = [];

    if (is_array($schema)) {
        $graph = $schema;
    } elseif ($page instanceof \App\Models\Page) {
        $payload = $page->payload ?? [];
        $pageUrl = $page->publicUrl();
        $ogImg = $page->ogImageUrl();

        $graph = match ($page->type) {
            \App\Enums\PageType::SALES_PORTFOLIO => [
                '@context' => 'https://schema.org',
                '@type' => 'ProfilePage',
                'url' => $pageUrl,
                'name' => $page->title,
                'mainEntity' => array_filter([
                    '@type' => 'Person',
                    'name' => data_get($payload, 'profile.full_name', $page->title),
                    'jobTitle' => data_get($payload, 'profile.job_title'),
                    'worksFor' => data_get($payload, 'profile.company')
                        ? ['@type' => 'Organization', 'name' => data_get($payload, 'profile.company')]
                        : null,
                    'description' => data_get($payload, 'profile.bio', $page->meta_description),
                    'image' => $ogImg,
                    'url' => $pageUrl,
                    'sameAs' => collect(data_get($payload, 'profile.social_links', []))
                        ->pluck('url')
                        ->filter()
                        ->values()
                        ->all(),
                ]),
            ],

            \App\Enums\PageType::EVENT_INVITATION => $page->shouldBeIndexed() ? [
                '@context' => 'https://schema.org',
                '@type' => 'Event',
                'name' => $page->title,
                'description' => $page->meta_description ?: data_get($payload, 'cover.opening_quote'),
                'startDate' => data_get($payload, 'cover.event_date_iso'),
                'image' => [$ogImg],
                'url' => $pageUrl,
                'location' => [
                    '@type' => 'Place',
                    'name' => data_get($payload, 'events.0.venue_name', 'Lokasi Acara'),
                    'address' => [
                        '@type' => 'PostalAddress',
                        'streetAddress' => data_get($payload, 'events.0.address', ''),
                        'addressCountry' => 'ID',
                    ],
                ],
            ] : [],

            \App\Enums\PageType::LINKS_HUB => array_filter([
                '@context' => 'https://schema.org',
                '@type' => data_get($payload, 'modules.organization.enabled') ? 'Organization' : 'LocalBusiness',
                'name' => data_get($payload, 'profile.display_name', $page->title),
                'description' => data_get($payload, 'profile.bio', $page->meta_description),
                'url' => $pageUrl,
                'logo' => $ogImg,
                'address' => data_get($payload, 'profile.address'),
                'openingHours' => data_get($payload, 'profile.operating_hours'),
                'sameAs' => collect(data_get($payload, 'links', []))->pluck('url')->filter()->values()->all(),
            ]),

            \App\Enums\PageType::DIGITAL_MENU => [
                '@context' => 'https://schema.org',
                '@type' => 'Restaurant',
                'name' => data_get($payload, 'outlet.name', $page->title),
                'description' => data_get($payload, 'outlet.description', $page->meta_description),
                'url' => $pageUrl,
                'image' => $ogImg,
                'address' => data_get($payload, 'outlet.address'),
                'openingHours' => data_get($payload, 'outlet.operating_hours'),
                'hasMenu' => [
                    '@type' => 'Menu',
                    'name' => 'Menu ' . data_get($payload, 'outlet.name', $page->title),
                    'hasMenuSection' => collect(data_get($payload, 'categories', []))->map(function ($cat) {
                        return [
                            '@type' => 'MenuSection',
                            'name' => $cat['name'] ?? 'Menu',
                            'hasMenuItem' => collect($cat['items'] ?? [])->map(function ($item) {
                                return [
                                    '@type' => 'MenuItem',
                                    'name' => $item['name'] ?? '',
                                    'description' => $item['description'] ?? '',
                                    'offers' => [
                                        '@type' => 'Offer',
                                        'priceCurrency' => 'IDR',
                                        'price' => (int) ($item['price'] ?? 0),
                                    ],
                                ];
                            })->values()->all(),
                        ];
                    })->values()->all(),
                ],
            ],

            \App\Enums\PageType::FREELANCER_CV => [
                '@context' => 'https://schema.org',
                '@type' => 'ProfilePage',
                'url' => $pageUrl,
                'name' => $page->title,
                'mainEntity' => [
                    '@type' => 'Person',
                    'name' => data_get($payload, 'profile.full_name', $page->title),
                    'jobTitle' => data_get($payload, 'profile.headline'),
                    'description' => data_get($payload, 'profile.bio', $page->meta_description),
                    'knowsAbout' => data_get($payload, 'skills', []),
                    'image' => $ogImg,
                    'url' => $pageUrl,
                ],
            ],

            \App\Enums\PageType::PROMO_LANDING => [
                '@context' => 'https://schema.org',
                '@type' => 'Product',
                'name' => data_get($payload, 'hero.headline', $page->title),
                'description' => data_get($payload, 'hero.subheadline', $page->meta_description),
                'image' => [$ogImg],
                'url' => $pageUrl,
                'offers' => [
                    '@type' => 'Offer',
                    'priceCurrency' => 'IDR',
                    'price' => (int) (collect(data_get($payload, 'packages', []))->min('promo_price') ?? 0),
                    'availability' => 'https://schema.org/InStock',
                    'url' => $pageUrl,
                ],
            ],
        };
    }

    $encodedJsonLd = ! empty($graph)
        ? json_encode($graph, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT)
        : null;
@endphp

@if($encodedJsonLd)
<script type="application/ld+json">{!! $encodedJsonLd !!}</script>
@endif
