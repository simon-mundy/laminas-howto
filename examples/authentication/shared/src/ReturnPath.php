<?php

declare(strict_types=1);

namespace App\Auth;

use function is_string;
use function preg_match;

/**
 * Where to send someone after they sign in. Anything but a path on this site becomes the home page
 *
 * @api
 */
final class ReturnPath
{
    public const string SESSION_KEY = 'return_path';

    public static function from(mixed $candidate): string
    {
        // Browsers read //host and /\host as another site, and drop tabs and newlines before reading
        if (! is_string($candidate) || preg_match('#\A/(?!/)[^\\\\\x00-\x20\x7F]*\z#', $candidate) !== 1) {
            return '/';
        }

        return $candidate;
    }
}
