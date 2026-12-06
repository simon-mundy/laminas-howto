<?php

declare(strict_types=1);

namespace PracticalCode\Forms\Search;

use function intdiv;
use function sprintf;

/** @api */
final readonly class Product
{
    public function __construct(
        public string $name,
        public string $category,
        public int $cents,
        public bool $inStock,
    ) {}

    public function price(): string
    {
        return sprintf('%d.%02d', intdiv($this->cents, num2: 100), $this->cents % 100);
    }
}
