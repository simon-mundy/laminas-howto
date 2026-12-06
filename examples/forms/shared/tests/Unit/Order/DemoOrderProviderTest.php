<?php

declare(strict_types=1);

namespace AppTest\Forms\Unit\Order;

use App\Forms\Order\DemoOrderProvider;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

#[Group('unit')]
final class DemoOrderProviderTest extends TestCase
{
    #[Test]
    public function returnsAFreshOrderEachTime(): void
    {
        $provider = new DemoOrderProvider();

        static::assertNotSame($provider->current(), $provider->current());
    }
}
