<?php

declare(strict_types=1);

namespace PracticalCode\Forms\Order;

use function array_map;
use function array_sum;
use function intdiv;
use function sprintf;

final class Order
{
    /** @param list<Line> $lines */
    public function __construct(
        public string $reference = '',
        public array $lines = [],
    ) {}

    /** The sum of all lines, with two decimal places */
    public function total(): string
    {
        $cents = array_sum(array_map(static fn(Line $line): int => $line->totalInCents(), $this->lines));

        return sprintf('%d.%02d', intdiv($cents, num2: 100), $cents % 100);
    }
}
