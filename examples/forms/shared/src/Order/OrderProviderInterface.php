<?php

declare(strict_types=1);

namespace PracticalCode\Forms\Order;

/** @api */
interface OrderProviderInterface
{
    public function current(): Order;
}
