<?php

declare(strict_types=1);

namespace PracticalCode\FormsTest\Unit\Order;

use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use PracticalCode\Forms\Order\DemoOrderProvider;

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
