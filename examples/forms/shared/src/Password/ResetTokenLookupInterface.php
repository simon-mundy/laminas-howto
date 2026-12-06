<?php

declare(strict_types=1);

namespace PracticalCode\Forms\Password;

use SensitiveParameter;

/** @api */
interface ResetTokenLookupInterface
{
    /**
     * Returns the account a reset link belongs to, or null if the token is unknown, used or expired.
     */
    public function accountFor(#[SensitiveParameter] string $token): ?string;
}
