<?php

declare(strict_types=1);

namespace App\Services\Publisher\Strategies;

final class WordPressStrategy implements PublishingStrategyInterface
{
    public function publish(string $content): array
    {
        return [
            'status' => true,
            'message' => 'Article published on WordPress!',
            'content' => $content,
            'platform' => 'WordPress',
        ];

    }
}
