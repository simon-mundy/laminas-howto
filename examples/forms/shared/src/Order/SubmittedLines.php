<?php

declare(strict_types=1);

namespace PracticalCode\Forms\Order;

use function array_key_exists;
use function array_slice;
use function count;
use function is_array;
use function is_string;

/**
 * The order lines as they were sent, made safe to give to the form
 *
 * A request can hold anything. Whatever is not a line is dropped, whatever is not text becomes an
 * empty string, lines marked for removal are left out, and there is always at least one line.
 */
final readonly class SubmittedLines
{
    /**
     * @param non-empty-list<array{description: string, quantity: string, price: string}> $rows
     * @param int<0, max> $submitted How many lines were sent, which may be more than were kept
     * @param positive-int|null $removed The number of the first line left out for removal, counting from one
     */
    private function __construct(
        public array $rows,
        public int $submitted,
        public ?int $removed,
    ) {}

    /** @param positive-int $max */
    public static function from(mixed $lines, int $max): self
    {
        $rows    = [];
        $removed = null;

        /** @var mixed $line */
        foreach (is_array($lines) ? $lines : [] as $line) {
            if (! is_array($line)) {
                continue;
            }

            if (array_key_exists('remove', $line)) {
                $removed ??= count($rows) + 1;
                continue;
            }

            $rows[] = [
                'description' => self::text($line['description'] ?? null),
                'quantity'    => self::text($line['quantity'] ?? null),
                'price'       => self::text($line['price'] ?? null),
            ];
        }

        $kept = array_slice($rows, offset: 0, length: $max);

        return new self([] === $kept ? [self::blank()] : $kept, count($rows), $removed);
    }

    /** @return array{description: string, quantity: string, price: string} */
    private static function blank(): array
    {
        return ['description' => '', 'quantity' => '1', 'price' => ''];
    }

    private static function text(mixed $value): string
    {
        return is_string($value) ? $value : '';
    }

    /**
     * Adds an empty line, unless there are already $max
     *
     * @param positive-int $max
     */
    public function withBlankRow(int $max): self
    {
        if ($max <= count($this->rows)) {
            return $this;
        }

        $rows = [...$this->rows, self::blank()];

        return new self($rows, count($rows), $this->removed);
    }
}
