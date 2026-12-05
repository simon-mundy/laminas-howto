<?php

declare(strict_types=1);

namespace ApplicationTest\Integration;

use ApplicationTest\Trait\RunsApplicationTrait;
use LaminasHowto\FormsTest\TestAsset\AbstractListInputScenarios;
use Override;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\RunTestsInSeparateProcesses;

#[Group('integration')]
#[Group('handler')]
#[RunTestsInSeparateProcesses]
final class ListInputTest extends AbstractListInputScenarios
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
