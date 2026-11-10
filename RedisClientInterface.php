<?php

declare(strict_types=1);

namespace GalacticShrine\Ender\Bridge\RedisClient;

/**
 * Small Redis command boundary. Commands are sent in RESP order as strings.
 * Enables unit tests without Redis, while production can use ext-redis.
 */
interface RedisClientInterface
{
    public function Command(string $Name, string ...$Arguments): mixed;
}
