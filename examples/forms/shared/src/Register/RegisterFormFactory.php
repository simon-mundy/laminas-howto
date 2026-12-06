<?php

declare(strict_types=1);

namespace PracticalCode\Forms\Register;

use Psr\Container\ContainerInterface;

/** @api */
final class RegisterFormFactory
{
    public function __invoke(ContainerInterface $container): RegisterForm
    {
        return new RegisterForm($container->get(EmailAvailabilityInterface::class));
    }
}
