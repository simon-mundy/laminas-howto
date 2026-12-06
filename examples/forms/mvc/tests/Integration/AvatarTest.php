<?php

declare(strict_types=1);

namespace ApplicationTest\Integration;

use ApplicationTest\Trait\RunsApplicationTrait;
use Override;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\RunTestsInSeparateProcesses;
use PracticalCode\FormsTest\TestAsset\AbstractAvatarScenarios;

#[Group('integration')]
#[Group('handler')]
#[RunTestsInSeparateProcesses]
final class AvatarTest extends AbstractAvatarScenarios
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
