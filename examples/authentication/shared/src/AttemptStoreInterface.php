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
     * Count one attempt and return the total, including this one, in a single step
     */
    public function record(string $key): int;

    /**
     * Take back one counted attempt
     */
    public function release(string $key): void;
}
