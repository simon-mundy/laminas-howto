<?php

declare(strict_types=1);

namespace App\Forms\Profile;

use App\Forms\Register\EmailAvailabilityInterface;
use Psr\Container\ContainerInterface;

/** @api */
final class ProfileFormFactory
{
    public function __invoke(ContainerInterface $container): ProfileForm
    {
        return new ProfileForm($container->get(EmailAvailabilityInterface::class));
    }
}
