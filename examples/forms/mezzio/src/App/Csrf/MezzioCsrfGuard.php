<?php

declare(strict_types=1);

namespace App\Csrf;

use Mezzio\Csrf\CsrfGuardInterface as MezzioGuardInterface;
use Override;
use PracticalCode\Forms\Csrf\CsrfGuardInterface;
use SensitiveParameter;

/** @api */
final readonly class MezzioCsrfGuard implements CsrfGuardInterface
{
    public function __construct(
        private MezzioGuardInterface $guard,
    ) {}

    #[Override]
    public function generate(string $key): string
    {
        return $this->guard->generateToken("__csrf.{$key}");
    }

    #[Override]
    public function validate(string $key, #[SensitiveParameter] string $token): bool
    {
        return $this->guard->validateToken($token, "__csrf.{$key}");
    }
}
