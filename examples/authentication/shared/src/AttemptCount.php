<?php

declare(strict_types=1);

namespace App\Auth;

/**
 * How many attempts a key has, and how long until its count expires
 *
 * @api
 */
final readonly class AttemptCount
{
    public function __construct(
        public int $attempts,
        public int $secondsLeft,
    ) {}
}
