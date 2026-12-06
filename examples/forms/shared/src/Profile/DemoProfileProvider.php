<?php

declare(strict_types=1);

namespace PracticalCode\Forms\Profile;

use Override;

/**
 * Returns the same made-up person every time. Replace it with your user storage
 *
 * @api
 */
final class DemoProfileProvider implements ProfileProviderInterface
{
    #[Override]
    public function current(): Profile
    {
        return new Profile(
            name: 'Sam Taylor',
            email: 'sam@example.com',
            country: 'AU',
        );
    }
}
