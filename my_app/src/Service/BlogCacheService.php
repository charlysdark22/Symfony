<?php

namespace App\Service;

use Symfony\Contracts\Cache\CacheInterface;
use Symfony\Contracts\Cache\ItemInterface;

class BlogCacheService
{
    public function __construct(
        private readonly CacheInterface $cache
    ) {}

    public function get(string $key, callable $callback, int $expiresAfter = 3600)
    {
        return $this->cache->get($key, function (ItemInterface $item) use ($callback, $expiresAfter) {
            $item->expiresAfter($expiresAfter);
            return $callback();
        });
    }

    public function invalidate(string $key): void
    {
        $this->cache->delete($key);
    }
}