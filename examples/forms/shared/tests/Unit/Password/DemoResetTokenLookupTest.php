<?php

declare(strict_types=1);

namespace LaminasHowto\FormsTest\Unit\Password;

use LaminasHowto\Forms\Password\DemoResetTokenLookup;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use SensitiveParameter;

#[Group('unit')]
final class DemoResetTokenLookupTest extends TestCase
{
    /** @return array<string, array{string, ?string}> */
    public static function tokens(): array
    {
        return [
            'the demo token' => ['demo-reset-token', 'sam@example.com'],
            'another token'  => ['demo-reset-tokeN', null],
            'no token'       => ['', null],
        ];
    }

    #[Test]
    #[DataProvider('tokens')]
    public function knowsOnlyTheDemoToken(#[SensitiveParameter] string $token, ?string $account): void
    {
        static::assertSame($account, new DemoResetTokenLookup()->accountFor($token));
    }
}
