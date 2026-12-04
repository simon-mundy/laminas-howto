<?php

declare(strict_types=1);

namespace LaminasHowto\FormsTest\Unit\Login;

use LaminasHowto\Forms\Login\DemoCredentialChecker;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use SensitiveParameter;

#[Group('unit')]
final class DemoCredentialCheckerTest extends TestCase
{
    /** @return array<string, array{string, string, bool}> */
    public static function attempts(): array
    {
        return [
            'the demo account' => ['sam@example.com', 'correct horse battery staple', true],
            'any letter case'  => ['Sam@Example.com', 'correct horse battery staple', true],
            'wrong password'   => ['sam@example.com', 'wrong', false],
            'unknown account'  => ['alex@example.com', 'correct horse battery staple', false],
        ];
    }

    #[Test]
    #[DataProvider('attempts')]
    public function acceptsOnlyTheDemoAccount(
        string $email,
        #[SensitiveParameter]
        string $password,
        bool $accepted,
    ): void {
        static::assertSame($accepted, new DemoCredentialChecker()->check($email, $password));
    }
}
