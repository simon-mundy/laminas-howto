<?php

declare(strict_types=1);

namespace PracticalCode\FormsTest\Unit\Order;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use PracticalCode\Forms\Order\Line;
use PracticalCode\Forms\Order\Order;

#[Group('unit')]
final class OrderTest extends TestCase
{
    /** @return array<string, array{list<Line>, string}> */
    public static function orders(): array
    {
        return [
            'no lines'  => [[], '0.00'],
            'cents'     => [[new Line('A', 1, '0.07')], '0.07'],
            'two lines' => [[new Line('A', 10, '3.50'), new Line('B', 1, '26')], '61.00'],
        ];
    }

    /** @param list<Line> $lines */
    #[Test]
    #[DataProvider('orders')]
    public function addsUpItsLines(array $lines, string $total): void
    {
        static::assertSame($total, new Order('R', $lines)->total());
    }
}
