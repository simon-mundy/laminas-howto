<?php

declare(strict_types=1);

namespace App\Forms\Register;

/** @api */
interface EmailAvailabilityInterface
{
    public function isAvailable(string $email): bool;
}
