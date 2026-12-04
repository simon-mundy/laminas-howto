<?php

declare(strict_types=1);

namespace LaminasHowto\FormsTest\Unit\Register;

use LaminasHowto\Forms\Register\DemoEmailAvailability;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

#[Group('unit')]
final class DemoEmailAvailabilityTest extends TestCase
{
    /** @return array<string, array{string, bool}> */
    public static function addresses(): array
    {
        return [
            'the demo account'     => ['sam@example.com', false],
            'in different letters' => ['Sam@Example.com', false],
            'another demo account' => ['pat@example.com', false],
            'anyone else'          => ['alex@example.com', true],
        ];
    }

    #[Test]
    #[DataProvider('addresses')]
    public function treatsOnlyTheDemoAccountsAsTaken(string $email, bool $available): void
    {
        static::assertSame($available, new DemoEmailAvailability()->isAvailable($email));
    }
}
