<?php

declare(strict_types=1);

namespace PracticalCode\Forms\Register;

/** @api */
interface EmailAvailabilityInterface
{
    public function isAvailable(string $email): bool;
}
