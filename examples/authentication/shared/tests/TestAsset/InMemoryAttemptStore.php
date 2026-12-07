<?php

declare(strict_types=1);

namespace AppTest\Auth\TestAsset;

use App\Auth\AttemptStoreInterface;
use Override;

use function max;

final class InMemoryAttemptStore implements AttemptStoreInterface
{
    /** @var array<string, int> */
    private array $counts = [];

    public function expireAll(): void
    {
        $this->counts = [];
    }

    #[Override]
    public function forget(string $key): void
    {
        unset($this->counts[$key]);
    }

    #[Override]
    public function record(string $key): int
    {
        return $this->counts[$key] = ($this->counts[$key] ?? 0) + 1;
    }

    #[Override]
    public function release(string $key): void
    {
        $this->counts[$key] = max(0, ($this->counts[$key] ?? 0) - 1);
    }
}
