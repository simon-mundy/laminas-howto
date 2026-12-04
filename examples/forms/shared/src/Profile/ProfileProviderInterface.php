<?php

declare(strict_types=1);

namespace LaminasHowto\Forms\Profile;

/** @api */
interface ProfileProviderInterface
{
    /**
     * The profile of the signed-in person.
     */
    public function current(): Profile;
}
