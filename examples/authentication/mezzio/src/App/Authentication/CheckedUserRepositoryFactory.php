<?php

declare(strict_types=1);

namespace App\Authentication;

use App\Forms\Login\CredentialCheckerInterface;
use Mezzio\Authentication\UserInterface;
use Psr\Container\ContainerInterface;

/** @api */
final class CheckedUserRepositoryFactory
{
    public function __invoke(ContainerInterface $container): CheckedUserRepository
    {
        /** @var callable(string): UserInterface $userFactory */
        $userFactory = $container->get(UserInterface::class);

        return new CheckedUserRepository(
            $container->get(CredentialCheckerInterface::class),
            $userFactory(...),
        );
    }
}
