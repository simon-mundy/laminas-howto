<?php

declare(strict_types=1);

namespace Application\Authentication;

use App\Forms\Login\CredentialCheckerInterface;
use Laminas\Authentication\Adapter\AdapterInterface;
use Laminas\Authentication\Result;
use Override;
use SensitiveParameter;

/**
 * Checks one set of credentials
 *
 * @api
 */
final readonly class CredentialAdapter implements AdapterInterface
{
    public function __construct(
        private CredentialCheckerInterface $credentials,
        private string $email,
        #[SensitiveParameter]
        private string $password,
    ) {}

    #[Override]
    public function authenticate(): Result
    {
        if (! $this->credentials->check($this->email, $this->password)) {
            return new Result(Result::FAILURE_CREDENTIAL_INVALID, null);
        }

        return new Result(Result::SUCCESS, $this->email);
    }
}
