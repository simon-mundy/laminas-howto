<?php

declare(strict_types=1);

namespace AppTest\Integration;

use AppTest\Forms\TestAsset\AbstractOrderScenarios;
use AppTest\Trait\DispatchesRequestsTrait;
use Override;
use PHPUnit\Framework\Attributes\Group;

#[Group('integration')]
#[Group('handler')]
final class OrderTest extends AbstractOrderScenarios
{
    use DispatchesRequestsTrait;

    #[Override]
    protected function setUp(): void
    {
        $this->bootApplication();
    }
}
