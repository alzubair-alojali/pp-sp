<?php

declare(strict_types=1);

namespace App\Services\Publisher\Strategies;

interface PublishingStrategyInterface
{
    public function publish(string $content): array;
}
