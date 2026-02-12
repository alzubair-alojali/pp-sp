<?php

declare(strict_types=1);

namespace App\Services\Publisher;

use App\Services\Publisher\Pipes\HtmlFormatter;
use App\Services\Publisher\Pipes\ProfanityFilter;
use App\Services\Publisher\Pipes\SeoInjector;
use App\Services\Publisher\Strategies\PublishingStrategyInterface;
use App\Services\Publisher\Strategies\TwitterStrategy;
use App\Services\Publisher\Strategies\WordPressStrategy;
use Illuminate\Pipeline\Pipeline;
use InvalidArgumentException;

final class ContentPublisherService
{
    public function __construct(protected readonly Pipeline $pipeline)
    {
    }

    public function publish(string $content, string $platform): array
    {
        $strategy = $this->getStrategy($platform);

        $processedContent = $this->pipeline
            ->send($content)
            ->through([
                ProfanityFilter::class,
                HtmlFormatter::class,
                SeoInjector::class,
            ])
            ->thenReturn();

        return $strategy->publish($processedContent);
    }

    protected function getStrategy(string $platform): PublishingStrategyInterface
    {
        return match (strtolower($platform)) {
            'twitter' => new TwitterStrategy(),
            'wordpress', 'blog' => new WordPressStrategy(),
            default => throw new InvalidArgumentException("Platform [{$platform}] is not supported."),
        };
    }
}
