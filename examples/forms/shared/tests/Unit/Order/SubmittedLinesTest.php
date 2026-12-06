<?php

declare(strict_types=1);

namespace PracticalCode\FormsTest\Unit\Order;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use PracticalCode\Forms\Order\SubmittedLines;

use function array_fill;
use function array_keys;
use function count;

#[Group('unit')]
final class SubmittedLinesTest extends TestCase
{
    private const array BLANK = ['description' => '', 'quantity' => '1', 'price' => ''];

    private const array LINE = ['description' => 'Pen', 'quantity' => '2', 'price' => '1.00'];

    /** @return array<string, array{mixed}> */
    public static function nothingUsable(): array
    {
        return [
            'missing'             => [null],
            'text'                => ['zzz'],
            'empty'               => [[]],
            'lines that are text' => [['zzz', 'yyy']],
        ];
    }

    /** @return array<string, array{list<mixed>, positive-int|null}> */
    public static function removals(): array
    {
        $marked = [...self::LINE, 'remove' => '1'];

        return [
            'none'                 => [[self::LINE], null],
            'a later line'         => [[self::LINE, $marked], 2],
            'the first of several' => [[self::LINE, $marked, $marked], 2],
            'after a non-line'     => [['zzz', self::LINE, $marked], 2],
        ];
    }

    #[Test]
    public function addsABlankLine(): void
    {
        $lines = SubmittedLines::from([self::LINE], 3)->withBlankRow(3);

        static::assertSame([self::LINE, self::BLANK], $lines->rows);
    }

    #[Test]
    public function addsNothingToAFullList(): void
    {
        $full = SubmittedLines::from(array_fill(0, 3, self::LINE), 3);

        static::assertSame($full, $full->withBlankRow(3));
    }

    #[Test]
    #[DataProvider('nothingUsable')]
    public function alwaysHasALine(mixed $sent): void
    {
        static::assertSame([self::BLANK], SubmittedLines::from($sent, 3)->rows);
    }

    #[Test]
    public function keepsNoMoreThanTheMaximumButCountsThemAll(): void
    {
        $lines = SubmittedLines::from(array_fill(0, 5, self::LINE), 3);

        static::assertSame([3, 5], [count($lines->rows), $lines->submitted]);
    }

    #[Test]
    public function keepsOnlyTextFields(): void
    {
        $lines = SubmittedLines::from([['description' => ['x'], 'quantity' => 5, 'extra' => 'y']], 3);

        static::assertSame([['description' => '', 'quantity' => '', 'price' => '']], $lines->rows);
    }

    #[Test]
    public function leavesOutALineMarkedForRemoval(): void
    {
        $lines = SubmittedLines::from([[...self::LINE, 'remove' => '1'], self::LINE], 3);

        static::assertSame([[self::LINE], 1], [$lines->rows, $lines->removed]);
    }

    #[Test]
    public function numbersTheLinesFromZeroWhateverKeysWereSent(): void
    {
        $lines = SubmittedLines::from([7 => self::LINE, '"><b>' => self::LINE], 3);

        static::assertSame([0, 1], array_keys($lines->rows));
    }

    /** @param list<mixed> $sent */
    #[Test]
    #[DataProvider('removals')]
    public function numbersTheLineThatWasRemoved(array $sent, ?int $expected): void
    {
        static::assertSame($expected, SubmittedLines::from($sent, 3)->removed);
    }
}
