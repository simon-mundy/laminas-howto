<?php

declare(strict_types=1);

namespace PracticalCode\Forms\Login;

use Override;
use SensitiveParameter;

use function password_verify;
use function strcasecmp;

/**
 * Accepts a single hard-coded account, so that the example can be tried. Replace it with your user storage
 *
 * The password is "correct horse battery staple".
 *
 * @api
 */
final class DemoCredentialChecker implements CredentialCheckerInterface
{
    private const string EMAIL = 'sam@example.com';

    private const string PASSWORD_HASH = '$2y$12$.T9J2zh02yOnndJA31pmOOKKR6.Cv9a19ncH0PhbZuJ80RVdLrMLW';

    #[Override]
    public function check(string $email, #[SensitiveParameter] string $password): bool
    {
        // Always verify, so that response times do not reveal which accounts exist
        $matches = password_verify($password, self::PASSWORD_HASH);

        return $matches && 0 === strcasecmp($email, self::EMAIL);
    }
}
