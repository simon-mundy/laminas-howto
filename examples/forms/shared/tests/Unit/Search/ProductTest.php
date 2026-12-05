<?php

declare(strict_types=1);

namespace LaminasHowto\FormsTest\Unit\Search;

use LaminasHowto\Forms\Search\Product;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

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
