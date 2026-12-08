<?php

declare(strict_types=1);

namespace AppTest\Auth\Integration;

use App\Auth\PdoAttemptStore;
use Override;
use PDO;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

#[Group('integration')]
#[Group('repository')]
final class PdoAttemptStoreTest extends TestCase
{
    private int $now = 1000;

    private PdoAttemptStore $store;

    #[Test]
    public function countsEachKeyOnItsOwn(): void
    {
        $this->store->record('a');

        static::assertSame([2, 1], [$this->store->record('a')->attempts, $this->store->record('b')->attempts]);
    }

    #[Test]
    public function forgetsAKey(): void
    {
        $this->store->record('a');
        $this->store->forget('a');

        static::assertSame(1, $this->store->record('a')->attempts);
    }

    #[Test]
    public function neverCountsBelowZero(): void
    {
        $this->store->record('a');
        $this->store->release('a');
        $this->store->release('a');

        static::assertSame(1, $this->store->record('a')->attempts);
    }

    #[Test]
    public function reportsTheTimeLeftSinceTheFirstAttempt(): void
    {
        $this->store->record('a');
        $this->now += 300;

        static::assertSame(600, $this->store->record('a')->secondsLeft);
    }

    #[Test]
    public function startsAgainOnceTheFirstAttemptHasExpired(): void
    {
        $this->store->record('a');
        $this->now += 899;
        $this->store->record('a');
        ++$this->now;

        static::assertSame(1, $this->store->record('a')->attempts);
    }

    #[Test]
    public function takesBackOneAttempt(): void
    {
        $this->store->record('a');
        $this->store->record('a');
        $this->store->release('a');

        static::assertSame(2, $this->store->record('a')->attempts);
    }

    #[Override]
    protected function setUp(): void
    {
        $this->store = new PdoAttemptStore(new PDO('sqlite::memory:'), 900, fn(): int => $this->now);
    }
}
