<?php

declare(strict_types=1);

namespace App\Auth;

use function ceil;
use function hash;
use function sprintf;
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

    public function __construct(
        private AttemptStoreInterface $attempts,
    ) {}

    /**
     * The message to show someone who must wait, in whole minutes
     */
    public static function refusal(int $seconds): string
    {
        $minutes = (int) ceil($seconds / 60);

        return sprintf(
            'Too many sign-in attempts. Try again in %d %s',
            $minutes,
            1 === $minutes ? 'minute' : 'minutes',
        );
    }

    public function succeeded(string $email, string $address): void
    {
        $this->attempts->forget($this->key('account', $email));
        $this->attempts->release($this->key('address', $address));
    }

    /**
     * Counts the attempt, and answers how many seconds to wait, or 0 to go ahead. Call it before checking the
     * password, and check nothing unless it answers 0
     *
     * The address is counted first, so a refused address cannot go on locking other people out.
     */
    public function wait(string $email, string $address): int
    {
        $byAddress = $this->attempts->record($this->key('address', $address));

        if ($byAddress->attempts > self::ADDRESS_LIMIT) {
            return $byAddress->secondsLeft;
        }

        $byAccount = $this->attempts->record($this->key('account', $email));

        return $byAccount->attempts > self::ACCOUNT_LIMIT ? $byAccount->secondsLeft : 0;
    }

    private function key(string $kind, string $value): string
    {
        return hash('sha256', $kind . ':' . strtolower($value));
    }
}
