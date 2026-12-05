<?php

declare(strict_types=1);

namespace LaminasHowto\Forms\Order;

/** @api */
interface OrderProviderInterface
{
    public function current(): Order;
}
