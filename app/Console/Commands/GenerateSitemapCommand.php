<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Models\Page;
use Illuminate\Console\Command;
use Spatie\Sitemap\Sitemap;
use Spatie\Sitemap\Tags\Url;

class GenerateSitemapCommand extends Command
{
    protected $signature = 'sitemap:generate';

    protected $description = 'Generate public sitemap.xml containing platform pages and indexable user micro-sites.';

    public function handle(): int
    {
        $sitemap = Sitemap::create()
            ->add(Url::create(url('/'))->setPriority(1.0)->setChangeFrequency(Url::CHANGE_FREQUENCY_DAILY))
            ->add(Url::create(url('/templates'))->setPriority(0.9)->setChangeFrequency(Url::CHANGE_FREQUENCY_WEEKLY))
            ->add(Url::create(url('/pricing'))->setPriority(0.9)->setChangeFrequency(Url::CHANGE_FREQUENCY_WEEKLY))
            ->add(Url::create(url('/terms'))->setPriority(0.4)->setChangeFrequency(Url::CHANGE_FREQUENCY_MONTHLY))
            ->add(Url::create(url('/privacy'))->setPriority(0.4)->setChangeFrequency(Url::CHANGE_FREQUENCY_MONTHLY));

        $count = 0;

        Page::query()
            ->publiclyIndexable()
            ->orderBy('id')
            ->chunkById(500, function ($pages) use ($sitemap, &$count): void {
                foreach ($pages as $page) {
                    $sitemap->add($page);
                    $count++;
                }
            });

        $targetPath = public_path('sitemap.xml');
        $sitemap->writeToFile($targetPath);

        $this->info("Sitemap generated at {$targetPath} with {$count} public micro-sites.");

        return self::SUCCESS;
    }
}
