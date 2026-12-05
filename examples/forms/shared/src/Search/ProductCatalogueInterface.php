<?php

declare(strict_types=1);

namespace LaminasHowto\Forms\Search;

/** @api */
interface ProductCatalogueInterface
{
    /**
     * @param array{q: string, categories: list<string>, in_stock: string, sort: string} $criteria The
     *     validated data of ProductSearchForm
     * @return list<Product>
     */
    public function search(array $criteria): array;
}
