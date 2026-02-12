<?php

declare(strict_types=1);

namespace App\Services\Publisher\Pipes;

use Closure;

final class ProfanityFilter
{
    protected array $badWords = ['badword', 'damn', 'cursed'];

    public function handle(string $content, Closure $next): mixed
    {
        foreach ($this->badWords as $word) {
            $content = str_ireplace($word, '***', $content);
        }

        return $next($content);
    }
}
