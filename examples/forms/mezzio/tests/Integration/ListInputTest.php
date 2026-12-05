<?php

declare(strict_types=1);

namespace AppTest\Integration;

use AppTest\Trait\DispatchesRequestsTrait;
use LaminasHowto\FormsTest\TestAsset\AbstractListInputScenarios;
use Override;
use PHPUnit\Framework\Attributes\Group;

#[Group('integration')]
#[Group('handler')]
final class ListInputTest extends AbstractListInputScenarios
{
    use DispatchesRequestsTrait;

    #[Override]
    protected function setUp(): void
    {
        $this->bootApplication();
    }
}
