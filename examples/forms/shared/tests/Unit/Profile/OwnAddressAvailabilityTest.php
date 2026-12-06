<?php

declare(strict_types=1);

namespace PracticalCode\FormsTest\Unit\Profile;

use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use PracticalCode\Forms\Profile\OwnAddressAvailability;
use PracticalCode\FormsTest\TestAsset\SpyEmailAvailability;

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
