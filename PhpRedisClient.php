<?php

declare(strict_types=1);

namespace GalacticShrine\Ender\Bridge\RedisClient;

use GalacticShrine\Translation\Contracts\ExceptionMessages;
use RuntimeException;
use Throwable;

/** Adapter for a configured, connected ext-redis Redis instance. */
final readonly class PhpRedisClient implements RedisClientInterface
{
    public function __construct(private object $Connection)
    {
        if (!class_exists('Redis') || !$Connection instanceof \Redis) {
            $Exception = new RuntimeException('ext-redis is required for PhpRedisClient.');
            if (class_exists(ExceptionMessages::class)) {
                ExceptionMessages::Attach(
                    $Exception,
                    'ender.redis.client_unavailable',
                );
            }
            throw $Exception;
        }
    }

    public function Command(string $Name, string ...$Arguments): mixed
    {
        try {
            $this->Connection->clearLastError();
            $Result = $this->Connection->rawCommand($Name, ...$Arguments);
            $Error = $this->Connection->getLastError();
            if (is_string($Error) && $Error !== '') {
                $Exception = new RuntimeException('Redis ' . $Name . ': ' . $Error);
                if (class_exists(ExceptionMessages::class)) {
                    ExceptionMessages::Attach(
                        $Exception,
                        'ender.redis.operation_failed',
                    );
                }
                throw $Exception;
            }
            return $Result;
        } catch (Throwable $Error) {
            $Exception = new RuntimeException('Redis command ' . $Name . ' failed: ' . $Error->getMessage(), 0, $Error);
            if (class_exists(ExceptionMessages::class)) {
                ExceptionMessages::Attach(
                    $Exception,
                    'ender.redis.operation_failed',
                );
            }
            throw $Exception;
        }
    }
}
