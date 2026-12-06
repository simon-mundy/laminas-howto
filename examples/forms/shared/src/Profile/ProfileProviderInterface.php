<?php

declare(strict_types=1);

namespace PracticalCode\Forms\Profile;

/** @api */
interface ProfileProviderInterface
{
    /**
     * The profile of the signed-in person.
     */
    public function current(): Profile;
}
