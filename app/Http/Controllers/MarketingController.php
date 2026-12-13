<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Enums\PageType;
use App\Enums\PlanTier;
use App\Models\Page;
use App\Services\DefaultPayloadFactory;
use App\Services\TemplateRegistry;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MarketingController extends Controller
{
    public function __construct(
        private readonly TemplateRegistry $registry,
    ) {}

    public function home(): View
    {
        $schema = [
            '@context' => 'https://schema.org',
            '@graph' => [
                [
                    '@type' => 'WebSite',
                    'name' => 'slira.id',
                    'url' => url('/'),
                    'description' => 'Platform micro-site builder instan Indonesia untuk kartu nama sales, undangan pernikahan digital, links hub masjid & UMKM, QR menu kafe, CV freelancer, dan promo landing.',
                ],
                [
                    '@type' => 'SoftwareApplication',
                    'name' => 'slira.id',
                    'applicationCategory' => 'BusinessApplication',
                    'operatingSystem' => 'Web',
                    'url' => url('/'),
                    'offers' => [
                        '@type' => 'AggregateOffer',
                        'priceCurrency' => 'IDR',
                        'lowPrice' => 0,
                        'highPrice' => 299000,
                    ],
                ],
            ],
        ];

        return view('marketing.home', [
            'pageTypes' => PageType::cases(),
            'templateCount' => $this->registry->count(),
            'schema' => $schema,
        ]);
    }

    public function pricing(): View
    {
        $faqSchema = [
            '@context' => 'https://schema.org',
            '@type' => 'FAQPage',
            'mainEntity' => [
                [
                    '@type' => 'Question',
                    'name' => 'Apakah saya bisa membuat micro-site gratis di slira.id?',
                    'acceptedAnswer' => [
                        '@type' => 'Answer',
                        'text' => 'Ya. Paket Freemium Rp 0 selamanya sudah termasuk 1 halaman aktif dengan template standar dan URL slira.id/nama-anda.',
                    ],
                ],
                [
                    '@type' => 'Question',
                    'name' => 'Apa bedanya paket Pay-Per-Event dan Pro Langganan?',
                    'acceptedAnswer' => [
                        '@type' => 'Answer',
                        'text' => 'Pay-Per-Event dibayar sekali saja untuk 1 halaman aktif 6 atau 12 bulan (cocok untuk undangan pernikahan atau promo musiman). Paket Pro cocok untuk bisnis/sales aktif yang mengelola hingga 5 halaman sekaligus.',
                    ],
                ],
                [
                    '@type' => 'Question',
                    'name' => 'Apa yang terjadi saat masa aktif halaman berbayar habis?',
                    'acceptedAnswer' => [
                        '@type' => 'Answer',
                        'text' => 'Data halaman Anda tetap tersimpan aman minimal 90 hari. Halaman hanya menampilkan pemberitahuan masa aktif berakhir dan bisa diperpanjang kapan saja dari dashboard.',
                    ],
                ],
            ],
        ];

        return view('marketing.pricing', [
            'packages' => config('plans.packages', []),
            'schema' => $faqSchema,
        ]);
    }

    public function templates(Request $request): View
    {
        $selectedType = $request->query('type');
        $validTypes = array_map(static fn (PageType $t): string => $t->value, PageType::cases());
        if (! in_array($selectedType, $validTypes, true)) {
            $selectedType = null;
        }

        return view('marketing.templates', [
            'pageTypes' => PageType::cases(),
            'templates' => $this->registry->all(),
            'selectedType' => $selectedType,
        ]);
    }

    public function previewTemplate(string $type, string $theme): View
    {
        $pageType = PageType::tryFrom($type);
        if (! $pageType || ! $this->registry->exists($pageType, $theme)) {
            abort(404);
        }

        $meta = $this->registry->find($pageType, $theme);

        $demoPage = new Page([
            'slug' => 'preview-'.$theme,
            'type' => $pageType,
            'theme' => $theme,
            'plan_tier' => ($meta['tier'] ?? 'free') === 'premium' ? PlanTier::PRO_YEARLY : PlanTier::FREE,
            'title' => 'Pratinjau '.$meta['label'].' — '.$pageType->label(),
            'meta_description' => $meta['tagline'] ?? $pageType->description(),
            'payload' => DefaultPayloadFactory::forType($pageType, $theme),
            'is_active' => true,
            'is_indexable' => false,
            'is_suspended' => false,
        ]);

        $viewName = $this->registry->resolveViewName($pageType, $theme);

        return view($viewName, [
            'page' => $demoPage,
            'payload' => $demoPage->payload,
            'wishes' => collect(),
            'isPreview' => true,
        ]);
    }

    public function terms(): View
    {
        return view('marketing.terms');
    }

    public function privacy(): View
    {
        return view('marketing.privacy');
    }
}
