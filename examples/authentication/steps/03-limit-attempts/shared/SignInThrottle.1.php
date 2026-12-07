<?php

declare(strict_types=1);

namespace App\Auth;

use function hash;
use function strtolower;

/**
 * Slows down password guessing, aimed at one account
 *
 * @api
 */
final readonly class SignInThrottle
{
    public const int ACCOUNT_LIMIT = 5;

    public const int LIFETIME = 900;

    public const string REFUSED = 'Too many sign-in attempts. Wait 15 minutes, then try again';

    public function __construct(
        private AttemptStoreInterface $attempts,
    ) {}

    /**
     * Counts the attempt. Call it before checking the password, and check nothing when it answers false
     */
    public function allows(string $email): bool
    {
        return $this->attempts->record($this->key('account', $email)) <= self::ACCOUNT_LIMIT;
    }

    private function key(string $kind, string $value): string
    {
        return hash('sha256', $kind . ':' . strtolower($value));
    }
}
