<?php

declare(strict_types=1);

namespace App;

use App\Handler\OrderHandler;
use App\Handler\OrderHandlerFactory;
use Laminas\ServiceManager\Factory\InvokableFactory;
use PracticalCode\Forms\Order\DemoOrderProvider;
use PracticalCode\Forms\Order\OrderProviderInterface;

/** @api */
final class OrderConfigProvider
{
    /** @return array<string, mixed> */
    public function __invoke(): array
    {
        return [
            'dependencies' => [
                'aliases'   => [
                    OrderProviderInterface::class => DemoOrderProvider::class,
                ],
                'factories' => [
                    DemoOrderProvider::class => InvokableFactory::class,
                    OrderHandler::class      => OrderHandlerFactory::class,
                ],
            ],
        ];
    }
}
