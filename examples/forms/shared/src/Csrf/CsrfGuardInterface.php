<?php

declare(strict_types=1);

namespace PracticalCode\Forms\Csrf;

use SensitiveParameter;

/**
 * The only thing a shared form needs from a framework to protect itself against CSRF
 *
 * @api
 */
interface CsrfGuardInterface
{
    /**
     * Create a token and remember it for the next submission of the form identified by $key.
     */
    public function generate(string $key): string;

    /**
     * Check a token submitted by the form identified by $key. A token can only be checked once.
     */
    public function validate(string $key, #[SensitiveParameter] string $token): bool;
}
