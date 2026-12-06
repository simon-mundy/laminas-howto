<?php

declare(strict_types=1);

namespace PracticalCode\FormsTest\Unit\Profile;

use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use PracticalCode\Forms\Profile\DemoProfileProvider;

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
