<?php

declare(strict_types=1);

namespace LaminasHowto\Forms\Register;

use Override;

use function strcasecmp;

/**
 * Treats sam@example.com as taken, so that the example can be tried. Replace it with your user storage
 *
 * @api
 */
final class DemoEmailAvailability implements EmailAvailabilityInterface
{
    #[Override]
    public function isAvailable(string $email): bool
    {
        return 0 !== strcasecmp($email, 'sam@example.com');
    }
}
