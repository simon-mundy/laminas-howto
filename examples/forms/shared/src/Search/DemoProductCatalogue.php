<?php

declare(strict_types=1);

namespace PracticalCode\Forms\Search;

use Override;

use function array_filter;
use function in_array;
use function str_contains;
use function strtolower;
use function usort;

/**
 * Stands in for a database query in the running examples
 *
 * @api
 */
final class DemoProductCatalogue implements ProductCatalogueInterface
{
    #[Override]
    public function search(array $criteria): array
    {
        $term       = strtolower($criteria['q']);
        $categories = $criteria['categories'];

        $found = array_filter(
            $this->products(),
            static fn(Product $product): bool => (
                ('' === $term || str_contains(strtolower($product->name), $term))
                && ([] === $categories || in_array($product->category, $categories, strict: true))
                && ('1' !== $criteria['in_stock'] || $product->inStock)
            ),
        );

        usort($found, static fn(Product $a, Product $b): int => 'price' === $criteria['sort']
            ? $a->cents <=> $b->cents
            : $a->name <=> $b->name);

        return $found;
    }

    /** @return list<Product> */
    private function products(): array
    {
        return [
            new Product('Desk lamp', 'lighting', 3900, true),
            new Product('Floor lamp', 'lighting', 8900, false),
            new Product('Fountain pen', 'stationery', 2400, true),
            new Product('Notebook', 'stationery', 450, true),
            new Product('Oak desk', 'furniture', 24_900, false),
            new Product('Office chair', 'furniture', 12_900, true),
        ];
    }
}
