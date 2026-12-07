<?php

declare(strict_types=1);

namespace App;

use App\Authentication\CheckedUserRepository;
use App\Authentication\CheckedUserRepositoryFactory;
use App\Forms\Login\CredentialCheckerInterface;
use App\Forms\Login\DemoCredentialChecker;
use Laminas\ServiceManager\Factory\InvokableFactory;
use Mezzio\Authentication\AuthenticationInterface;
use Mezzio\Authentication\Session\PhpSession;
use Mezzio\Authentication\UserRepositoryInterface;

/** @api */
final class AuthenticationConfigProvider
{
    /** @return array<string, mixed> */
    public function __invoke(): array
    {
        return [
            'authentication' => [
                'username' => 'email',
                'redirect' => '/login',
            ],
            'dependencies'   => [
                'aliases'   => [
                    AuthenticationInterface::class    => PhpSession::class,
                    CredentialCheckerInterface::class => DemoCredentialChecker::class,
                    UserRepositoryInterface::class    => CheckedUserRepository::class,
                ],
                'factories' => [
                    CheckedUserRepository::class => CheckedUserRepositoryFactory::class,
                    DemoCredentialChecker::class => InvokableFactory::class,
                ],
            ],
        ];
    }
}
