<?php

declare(strict_types=1);

namespace App\Auth;

/**
 * Counts sign-in attempts for a limited time. It must be shared by every request and every server
 *
 * @api
 */
interface AttemptStoreInterface
{
    public function forget(string $key): void;

    /**
     * Count one attempt, in a single step, and return the total so far, including this one
     */
    public function record(string $key): AttemptCount;

    /**
     * Take back one counted attempt
     */
    public function release(string $key): void;
}
