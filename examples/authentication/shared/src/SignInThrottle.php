<?php

declare(strict_types=1);

namespace App\Auth;

use function hash;
use function strtolower;

/**
 * Slows down password guessing, whether it targets one account or comes from one address
 *
 * @api
 */
final readonly class SignInThrottle
{
    public const int ACCOUNT_LIMIT = 5;

    public const int ADDRESS_LIMIT = 30;

    public const int LIFETIME = 900;

    public const string REFUSED = 'Too many sign-in attempts. Wait 15 minutes, then try again';

    public function __construct(
        private AttemptStoreInterface $attempts,
    ) {}

    /**
     * Counts the attempt. Call it before checking the password, and check nothing when it answers false
     *
     * The address is counted first, so a refused address cannot go on locking other people out.
     */
    public function allows(string $email, string $address): bool
    {
        return (
            $this->attempts->record($this->key('address', $address)) <= self::ADDRESS_LIMIT
                && $this->attempts->record($this->key('account', $email)) <= self::ACCOUNT_LIMIT
        );
    }

    public function succeeded(string $email, string $address): void
    {
        $this->attempts->forget($this->key('account', $email));
        $this->attempts->release($this->key('address', $address));
    }

    private function key(string $kind, string $value): string
    {
        return hash('sha256', $kind . ':' . strtolower($value));
    }
}
