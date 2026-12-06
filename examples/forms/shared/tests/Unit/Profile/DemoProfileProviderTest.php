<?php

declare(strict_types=1);

namespace AppTest\Forms\Unit\Profile;

use App\Forms\Profile\DemoProfileProvider;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

#[Group('unit')]
final class DemoProfileProviderTest extends TestCase
{
    #[Test]
    public function returnsAFreshProfileEachTime(): void
    {
        $provider = new DemoProfileProvider();

        static::assertNotSame($provider->current(), $provider->current());
    }
}
