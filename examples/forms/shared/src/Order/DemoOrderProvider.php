<?php

declare(strict_types=1);

namespace PracticalCode\Forms\Order;

use Override;

/** A made-up order. Load yours from storage instead */
final class DemoOrderProvider implements OrderProviderInterface
{
    #[Override]
    public function current(): Order
    {
        return new Order('PO-1001', [
            new Line('Notebooks', 10, '3.50'),
            new Line('Desk lamp', 1, '26.00'),
        ]);
    }
}
