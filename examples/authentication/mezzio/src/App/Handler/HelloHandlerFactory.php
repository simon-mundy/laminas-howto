<?php

declare(strict_types=1);

namespace App\Handler;

/** @api */
final class HelloHandlerFactory
{
    public function __invoke(): HelloHandler
    {
        return new HelloHandler();
    }
}
