<?php

declare(strict_types=1);

namespace GalacticShrine\Ender\Bridge\RedisClient;

use RuntimeException;
use Throwable;

/** Adapter for a configured, connected ext-redis Redis instance. */
final readonly class PhpRedisClient implements RedisClientInterface
{
    public function __construct(private object $Connection)
    {
        if (!class_exists('Redis') || !$Connection instanceof \Redis) {
            throw new RuntimeException('ext-redis is required for PhpRedisClient.');
        }
    }

    public function Command(string $Name, string ...$Arguments): mixed
    {
        try {
            $this->Connection->clearLastError();
            $Result = $this->Connection->rawCommand($Name, ...$Arguments);
            $Error = $this->Connection->getLastError();
            if (is_string($Error) && $Error !== '') {
                throw new RuntimeException('Redis ' . $Name . ': ' . $Error);
            }
            return $Result;
        } catch (Throwable $Error) {
            throw new RuntimeException('Redis command ' . $Name . ' failed: ' . $Error->getMessage(), 0, $Error);
        }
    }
}
