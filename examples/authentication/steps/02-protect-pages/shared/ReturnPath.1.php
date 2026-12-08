<?php

declare(strict_types=1);

namespace App\Auth;

/**
 * Where to send someone after they sign in
 *
 * @api
 */
final class ReturnPath
{
    public const string SESSION_KEY = 'return_path';
}
