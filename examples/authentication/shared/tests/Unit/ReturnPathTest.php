<?php

declare(strict_types=1);

namespace AppTest\Auth\Unit;

use App\Auth\ReturnPath;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

#[Group('unit')]
final class ReturnPathTest extends TestCase
{
    /** @return array<string, array{mixed}> */
    public static function everythingElse(): array
    {
        return [
            'nothing'               => [null],
            'not a string'          => [['/account']],
            'empty'                 => [''],
            'another site'          => ['https://evil.example/'],
            'protocol relative'     => ['//evil.example'],
            'backslash after slash' => ['/\\evil.example'],
            'backslash later'       => ['/account\\..\\evil'],
            'tab between slashes'   => ["/\t/evil.example"],
            'trailing newline'      => ["/account\n"],
            'a space'               => ['/my file'],
            'delete character'      => ["/account\x7F"],
            'no leading slash'      => ['account'],
            'script address'        => ['javascript:alert(1)'],
        ];
    }

    /** @return array<string, array{string}> */
    public static function pathsOnThisSite(): array
    {
        return [
            'home'                  => ['/'],
            'a page'                => ['/account'],
            'a page with a query'   => ['/account?tab=billing&page=2'],
            'an encoded space'      => ['/files/my%20file'],
            'an address in a query' => ['/search?q=https://example.com'],
        ];
    }

    #[Test]
    #[DataProvider('everythingElse')]
    public function fallsBackToTheHomePage(mixed $candidate): void
    {
        static::assertSame('/', ReturnPath::from($candidate));
    }

    #[Test]
    #[DataProvider('pathsOnThisSite')]
    public function keepsAPathOnThisSite(string $path): void
    {
        static::assertSame($path, ReturnPath::from($path));
    }
}
