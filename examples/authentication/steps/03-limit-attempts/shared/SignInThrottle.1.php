<?php

declare(strict_types=1);

namespace App\Auth;

use function ceil;
use function hash;
use function sprintf;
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

    /**
     * Counts the attempt, and answers how many seconds to wait, or 0 to go ahead. Call it before checking the
     * password, and check nothing unless it answers 0
     */
    public function wait(string $email): int
    {
        $byAccount = $this->attempts->record($this->key('account', $email));

        return $byAccount->attempts > self::ACCOUNT_LIMIT ? $byAccount->secondsLeft : 0;
    }

    private function key(string $kind, string $value): string
    {
        return hash('sha256', $kind . ':' . strtolower($value));
    }
}
