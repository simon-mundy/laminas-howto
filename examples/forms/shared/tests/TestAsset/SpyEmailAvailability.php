<?php

declare(strict_types=1);

namespace AppTest\Forms\TestAsset;

use App\Forms\Register\EmailAvailabilityInterface;
use Override;

/**
 * Records every lookup and treats one address as taken
 */
final class SpyEmailAvailability implements EmailAvailabilityInterface
{
    public const string TAKEN = 'taken@example.com';

    /** @var list<string> */
    public private(set) array $lookups = [];

    #[Override]
    public function isAvailable(string $email): bool
    {
        $this->lookups[] = $email;

        return self::TAKEN !== $email;
    }
}
