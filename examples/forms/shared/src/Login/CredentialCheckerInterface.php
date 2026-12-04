<?php

declare(strict_types=1);

namespace LaminasHowto\Forms\Login;

use SensitiveParameter;

/** @api */
interface CredentialCheckerInterface
{
    public function check(string $email, #[SensitiveParameter] string $password): bool;
}
