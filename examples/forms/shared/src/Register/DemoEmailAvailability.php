<?php

declare(strict_types=1);

namespace PracticalCode\Forms\Register;

use Override;

use function in_array;
use function strtolower;

/**
 * Treats two addresses as taken, so that the examples can be tried. Replace it with your user storage
 *
 * @api
 */
final class DemoEmailAvailability implements EmailAvailabilityInterface
{
    private const array TAKEN = ['pat@example.com', 'sam@example.com'];

    #[Override]
    public function isAvailable(string $email): bool
    {
        return ! in_array(strtolower($email), self::TAKEN, strict: true);
    }
}
