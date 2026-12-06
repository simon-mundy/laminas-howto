<?php

declare(strict_types=1);

namespace PracticalCode\Forms\Profile;

/**
 * What a person can change about their own account
 *
 * @api
 */
final class Profile
{
    public function __construct(
        public string $name,
        public string $email,
        public string $country,
        public ?string $website = null,
        public ?string $bio = null,
        public string $contact = 'email',
    ) {}
}
