<?php

declare(strict_types=1);

namespace AppTest\Integration;

use AppTest\Trait\DispatchesRequestsTrait;
use Override;
use PHPUnit\Framework\Attributes\Group;
use PracticalCode\FormsTest\TestAsset\AbstractChangePasswordScenarios;

#[Group('integration')]
#[Group('handler')]
final class ChangePasswordTest extends AbstractChangePasswordScenarios
{
    use DispatchesRequestsTrait;

    #[Override]
    protected function setUp(): void
    {
        $this->bootApplication();
    }
}
