<?php

declare(strict_types=1);

namespace LaminasHowto\FormsTest\Unit\Order;

use LaminasHowto\Forms\Order\DemoOrderProvider;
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
