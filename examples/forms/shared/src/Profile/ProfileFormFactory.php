<?php

declare(strict_types=1);

namespace PracticalCode\Forms\Profile;

use PracticalCode\Forms\Register\EmailAvailabilityInterface;
use Psr\Container\ContainerInterface;

/** @api */
final class ProfileFormFactory
{
    public function __invoke(ContainerInterface $container): ProfileForm
    {
        return new ProfileForm($container->get(EmailAvailabilityInterface::class));
    }
}
