<?php

declare(strict_types=1);

namespace AppTest\Integration;

use AppTest\Trait\DispatchesRequestsTrait;
use LaminasHowto\FormsTest\TestAsset\AbstractContactScenarios;
use Override;
use PHPUnit\Framework\Attributes\Group;

#[Group('integration')]
#[Group('handler')]
final class ContactTest extends AbstractContactScenarios
{
    use DispatchesRequestsTrait;

    #[Override]
    protected function setUp(): void
    {
        $this->bootApplication();
    }
}
