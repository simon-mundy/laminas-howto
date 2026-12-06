<?php

declare(strict_types=1);

namespace AppTest\Forms\Unit\Profile;

use App\Forms\Profile\OwnAddressAvailability;
use AppTest\Forms\TestAsset\SpyEmailAvailability;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

#[Group('unit')]
final class OwnAddressAvailabilityTest extends TestCase
{
    #[Test]
    public function asksTheLookupWhenThereIsNoOwnAddress(): void
    {
        $availability = new OwnAddressAvailability(new SpyEmailAvailability(), null);

        static::assertFalse($availability->isAvailable(SpyEmailAvailability::TAKEN));
    }
}
