<?php

declare(strict_types=1);

namespace App\Handler;

use Mezzio\Template\TemplateRendererInterface;
use Psr\Container\ContainerInterface;

/** @api */
final class AccountHandlerFactory
{
    public function __invoke(ContainerInterface $container): AccountHandler
    {
        return new AccountHandler($container->get(TemplateRendererInterface::class));
    }
}
