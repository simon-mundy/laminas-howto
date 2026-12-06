<?php

declare(strict_types=1);

namespace PracticalCode\FormsTest\Unit\Register;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use PracticalCode\Forms\Register\DemoEmailAvailability;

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
