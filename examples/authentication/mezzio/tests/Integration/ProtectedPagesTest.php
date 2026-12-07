<?php

declare(strict_types=1);

namespace AppTest\Integration;

use AppTest\Auth\TestAsset\AbstractProtectedPageScenarios;
use AppTest\Trait\DispatchesRequestsTrait;
use Override;
use PHPUnit\Framework\Attributes\Group;

#[Group('integration')]
#[Group('handler')]
final class ProtectedPagesTest extends AbstractProtectedPageScenarios
{
    use DispatchesRequestsTrait;

    #[Override]
    protected function setUp(): void
    {
        $this->bootApplication();
    }
}
