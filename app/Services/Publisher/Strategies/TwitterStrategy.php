<?php

declare(strict_types=1);

namespace App\Services\Publisher\Strategies;

final class TwitterStrategy implements PublishingStrategyInterface
{
    public function publish(string $content): array
    {
        if (strlen($content) > 280) {
            return [
                'status' => false,
                'message' => 'Tweet too long! Max 280 characters.',
                'platform' => 'Twitter',
            ];
        }

        return [
            'status' => true,
            'message' => 'Tweet published successfully!',
            'content' => $content,
            'platform' => 'Twitter',
        ];
    }
}
