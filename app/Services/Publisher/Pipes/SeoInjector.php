<?php

declare(strict_types=1);

namespace App\Services\Publisher\Pipes;

use Closure;

final class SeoInjector
{
    protected array $keywords = ['#Laravel', '#PHP', '#DesignPatterns'];

    public function handle(string $content, Closure $next): mixed
    {
        $content .= "\n\n" . implode(' ', $this->keywords);

        return $next($content);
    }
}
