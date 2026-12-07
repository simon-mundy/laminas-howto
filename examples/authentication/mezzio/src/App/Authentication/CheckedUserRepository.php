<?php

declare(strict_types=1);

namespace App\Authentication;

use App\Forms\Login\CredentialCheckerInterface;
use Closure;
use Mezzio\Authentication\UserInterface;
use Mezzio\Authentication\UserRepositoryInterface;
use Override;
use SensitiveParameter;

/**
 * Turns accepted credentials into a user
 *
 * @api
 */
final readonly class CheckedUserRepository implements UserRepositoryInterface
{
    /** @param Closure(string): UserInterface $userFactory */
    public function __construct(
        private CredentialCheckerInterface $credentials,
        private Closure $userFactory,
    ) {}

    #[Override]
    public function authenticate(
        string $credential,
        #[SensitiveParameter]
        ?string $password = null,
    ): ?UserInterface {
        if (null === $password || ! $this->credentials->check($credential, $password)) {
            return null;
        }

        // Load the user's roles and details here, and pass them to the factory
        return ($this->userFactory)($credential);
    }
}
