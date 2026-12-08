<?php

declare(strict_types=1);

namespace AppTest\Auth\TestAsset;

use App\Auth\AttemptCount;
use App\Auth\AttemptStoreInterface;
use App\Auth\SignInThrottle;
use Override;

use function max;

/**
 * Counts attempts in memory, against a clock that only moves when a test says so
 */
final class InMemoryAttemptStore implements AttemptStoreInterface
{
    /** @var array<string, int> */
    private array $counts = [];

    /** @var array<string, int> */
    private array $expires = [];

    private int $now = 0;

    #[Override]
    public function forget(string $key): void
    {
        unset($this->counts[$key], $this->expires[$key]);
    }

    public function passTime(int $seconds): void
    {
        $this->now += $seconds;
    }

    #[Override]
    public function record(string $key): AttemptCount
    {
        if (($this->expires[$key] ?? 0) <= $this->now) {
            $this->counts[$key]  = 0;
            $this->expires[$key] = $this->now + SignInThrottle::LIFETIME;
        }

        $this->counts[$key] = ($this->counts[$key] ?? 0) + 1;

        return new AttemptCount($this->counts[$key], ($this->expires[$key] ?? $this->now) - $this->now);
    }

    #[Override]
    public function release(string $key): void
    {
        $this->counts[$key] = max(0, ($this->counts[$key] ?? 0) - 1);
    }
}
