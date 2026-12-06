<?php

declare(strict_types=1);

namespace PracticalCode\FormsTest\Unit\Order;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use PracticalCode\Forms\Order\Line;

#[Group('unit')]
final class LineTest extends TestCase
{
    /** @return array<string, array{int, string, int}> */
    public static function totals(): array
    {
        return [
            'whole amount'     => [3, '12', 3600],
            'two decimals'     => [2, '12.35', 2470],
            'one decimal'      => [1, '12.5', 1250],
            'small amount'     => [1, '0.05', 5],
            'not a float sum'  => [3, '0.10', 30],
            'largest accepted' => [9999, '999999.99', 999_899_990_001],
        ];
    }

    #[Test]
    #[DataProvider('totals')]
    public function countsMoneyExactly(int $quantity, string $price, int $cents): void
    {
        static::assertSame($cents, new Line('Thing', $quantity, $price)->totalInCents());
    }
}
