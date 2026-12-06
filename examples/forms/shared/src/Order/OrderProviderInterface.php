<?php

declare(strict_types=1);

namespace App\Forms\Order;

/** @api */
interface OrderProviderInterface
{
    public function current(): Order;
}
