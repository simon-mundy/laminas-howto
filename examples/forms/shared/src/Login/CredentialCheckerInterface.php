<?php

declare(strict_types=1);

namespace PracticalCode\Forms\Login;

use SensitiveParameter;

/** @api */
interface CredentialCheckerInterface
{
    public function check(string $email, #[SensitiveParameter] string $password): bool;
}
