<?php

declare(strict_types=1);

namespace PracticalCode\Forms\Order;

use function explode;
use function str_pad;

final class Line
{
    /** @param string $price Unit price with up to two decimal places, such as "12.50" */
    public function __construct(
        public string $description = '',
        public int $quantity = 1,
        public string $price = '',
    ) {}

    /** Counted in cents, because floating point numbers cannot hold money exactly */
    public function totalInCents(): int
    {
        [$units, $fraction] = [...explode('.', $this->price), ''];

        return $this->quantity * (((int) $units * 100) + (int) str_pad($fraction, length: 2, pad_string: '0'));
    }
}
