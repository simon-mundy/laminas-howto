<?php

declare(strict_types=1);

namespace ApplicationTest\Integration;

use ApplicationTest\Trait\RunsApplicationTrait;
use LaminasHowto\FormsTest\TestAsset\AbstractProfileScenarios;
use Override;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\RunTestsInSeparateProcesses;

#[Group('integration')]
#[Group('handler')]
#[RunTestsInSeparateProcesses]
final class ProfileTest extends AbstractProfileScenarios
{
    use RunsApplicationTrait;

    #[Override]
    protected function setUp(): void
    {
        $this->resetSession();
    }

    #[Override]
    protected function tearDown(): void
    {
        $this->resetSession();
    }
}
