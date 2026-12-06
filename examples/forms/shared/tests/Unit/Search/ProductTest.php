<?php

declare(strict_types=1);

namespace PracticalCode\FormsTest\Unit\Search;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use PracticalCode\Forms\Search\Product;

#[Group('unit')]
final class ProductTest extends TestCase
{
    /** @return array<string, array{int, string}> */
    public static function prices(): array
    {
        return ['whole' => [3900, '39.00'], 'cents' => [450, '4.50'], 'small' => [5, '0.05']];
    }

    #[Test]
    #[DataProvider('prices')]
    public function writesCentsAsAPrice(int $cents, string $expected): void
    {
        static::assertSame($expected, new Product('Pen', 'stationery', $cents, true)->price());
    }
}
