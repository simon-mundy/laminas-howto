<?php

declare(strict_types=1);

namespace PracticalCode\Forms\Profile;

use Override;
use PracticalCode\Forms\Register\EmailAvailabilityInterface;

use function strcasecmp;

/**
 * Lets people keep the address they already have, which a plain lookup would report as taken
 *
 * @api
 */
final readonly class OwnAddressAvailability implements EmailAvailabilityInterface
{
    public function __construct(
        private EmailAvailabilityInterface $emails,
        private ?string $own,
    ) {}

    #[Override]
    public function isAvailable(string $email): bool
    {
        if (null !== $this->own && 0 === strcasecmp($this->own, $email)) {
            return true;
        }

        return $this->emails->isAvailable($email);
    }
}
