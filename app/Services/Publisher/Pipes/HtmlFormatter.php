<?php

declare(strict_types=1);

namespace App\Services\Publisher\Pipes;

use Closure;

final class HtmlFormatter
{
    public function handle(string $content, Closure $next): mixed
    {
        $content = '<p>' . $content . '</p>';

        return $next($content);
    }
}
