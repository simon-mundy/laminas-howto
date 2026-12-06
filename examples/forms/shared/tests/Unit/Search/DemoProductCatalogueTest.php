<?php

declare(strict_types=1);

namespace PracticalCode\FormsTest\Unit\Search;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use PracticalCode\Forms\Search\DemoProductCatalogue;
use PracticalCode\Forms\Search\Product;

use function array_map;

#[Group('unit')]
final class DemoProductCatalogueTest extends TestCase
{
    /** @return array<string, array{array{q: string, categories: list<string>, in_stock: string, sort: string}, list<string>}> */
    public static function criteria(): array
    {
        return [
            'by name'  => [
                ['q' => 'Desk', 'categories' => [], 'in_stock' => '0', 'sort' => 'name'],
                ['Desk lamp', 'Oak desk'],
            ],
            'by price' => [
                ['q' => '', 'categories' => ['furniture'], 'in_stock' => '0', 'sort' => 'price'],
                ['Office chair', 'Oak desk'],
            ],
            'in stock' => [
                ['q' => '', 'categories' => ['lighting'], 'in_stock' => '1', 'sort' => 'name'],
                ['Desk lamp'],
            ],
        ];
    }

    /**
     * @param array{q: string, categories: list<string>, in_stock: string, sort: string} $criteria
     * @param list<string> $expected
     */
    #[Test]
    #[DataProvider('criteria')]
    public function findsAndOrdersProducts(array $criteria, array $expected): void
    {
        $found = new DemoProductCatalogue()->search($criteria);

        static::assertSame($expected, array_map(static fn(Product $product): string => $product->name, $found));
    }
}
