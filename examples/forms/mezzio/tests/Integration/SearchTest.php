<?php

declare(strict_types=1);

namespace AppTest\Integration;

use AppTest\Trait\DispatchesRequestsTrait;
use Override;
use PHPUnit\Framework\Attributes\Group;
use PracticalCode\FormsTest\TestAsset\AbstractSearchScenarios;

#[Group('integration')]
#[Group('handler')]
final class SearchTest extends AbstractSearchScenarios
{
    use DispatchesRequestsTrait;

    #[Override]
    protected function setUp(): void
    {
        $this->bootApplication();
    }
}
